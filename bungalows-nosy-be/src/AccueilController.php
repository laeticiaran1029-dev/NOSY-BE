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
        $prixBase = null;

        if ($erreurs === []) {
            $db = Base::ouvrir();
            $requete = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = :id');
            $requete->execute(['id' => $saisie['id_bungalow']]);
            $bungalow = $requete->fetch();

            if ($bungalow === false) {
                $erreurs[] = 'Le bungalow sélectionné n’existe pas.';
            } else {
                $prixBase = (int) $bungalow['prix_base'];
                $erreurs = array_merge(
                    $erreurs,
                    Validation::validerCapacite($saisie['adultes'], $saisie['enfants'], (int) $bungalow['capacite'])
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

        $detail = [];
        $sousTotalSaisonnier = 0;
        if ($erreurs === [] && $prixBase !== null) {
            foreach (Dates::nuits($saisie['arrivee'], $saisie['depart']) as $nuit) {
                $coefficient = Tarification::coefficientSaison($nuit);
                $prixNuit = intdiv($prixBase * $coefficient + 50, 100);
                $detail[] = [$nuit, $prixNuit];
                $sousTotalSaisonnier += $prixNuit;
            }
        }

        $this->page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $erreurs === [] ? [
                    ['Contrôles R1 à R5', 'Demande acceptable'],
                    ['Sous-total saisonnier (hors week-end)', $sousTotalSaisonnier],
                ] : [],
                'detail' => $detail,
                'reservable' => false,
            ],
            'message' => $erreurs === [] ? [
                'type' => 'ok',
                'texte' => 'Demande acceptable : les contrôles R1 à R5 sont passés. La majoration week-end et les autres éléments du devis ne sont pas encore appliqués.',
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
