<?php
declare(strict_types=1);

namespace Bungalows;

use Flight;

final class AccueilController
{
    /**
     * Affiche la page. Variables transmises à la vue (toutes facultatives) :
     *   saisie    : tableau des champs du formulaire, pour les réafficher
     *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
     *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
     *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
     */
    public function accueil(): void
    {
        $this->page();
    }

    public function devis(): void
    {
        $saisie = $this->demande();
        $jour = $this->jourDuFormulaire();
        $erreurs = Validation::validerDates($saisie['arrivee'], $saisie['depart'], $jour);

        if ($erreurs === []) {
            $db = Base::ouvrir();
            $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
            $requete->execute(['id' => $saisie['id_bungalow']]);
            $capacite = $requete->fetchColumn();

            if ($capacite === false) {
                $erreurs[] = 'Le bungalow sélectionné n’existe pas.';
            } else {
                $erreurs = array_merge(
                    $erreurs,
                    Validation::validerCapacite($saisie['adultes'], $saisie['enfants'], (int) $capacite)
                );
            }

            $erreurs = array_merge(
                $erreurs,
                Validation::validerDureeEtAdultes(
                    $saisie['arrivee'],
                    $saisie['depart'],
                    $saisie['adultes']
                )
            );
        }
        if ($erreurs === [] && !Disponnibilite::estLibre($db, $saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])) {
                $erreurs[] = 'Le bungalow est occupé sur cette période.';
        }

        $this->page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $erreurs === [] ? [['Contrôles R1, R3 et R4', 'Demande valide']] : [],
                'detail' => [],
                'reservable' => false,
            ],
            'message' => $erreurs === [] ? [
                'type' => 'ok',
                'texte' => 'La demande passe les contrôles R1, R3 et R4. La disponibilité n’est pas encore vérifiée.',
            ] : null,
        ]);
    }

    private function page(array $extra = []): void
    {
        $db = Base::ouvrir();
        Flight::render('accueil', $extra + [
            'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
            'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
            'jour' => $this->jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    private function demande(): array
    {
        $d = Flight::request()->data;
        return [
            'id_bungalow' => (int) $d->id_bungalow,
            'nom_client' => trim((string) $d->nom_client),
            'email' => trim((string) $d->email),
            'arrivee' => (string) $d->arrivee,
            'depart' => (string) $d->depart,
            'adultes' => (int) $d->adultes,
            'enfants' => (int) $d->enfants,
        ];
    }

    private function jourDuFormulaire(): string
    {
        $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
        return $jour !== '' ? $jour : date('Y-m-d');
    }
}
