<?php
declare(strict_types=1);

namespace Bungalows;

use Flight;
use DomainException;
use InvalidArgumentException;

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

    /** Contrôles R1 à R7 puis devis : utilisé par devis() et reserver(). */
    private function calculer(array $saisie, string $jour): array
    {
        $erreurs = Validation::validerDates($saisie['arrivee'], $saisie['depart'], $jour);
        $prixBase = null;
        $demandeValide = false;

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
            $demandeValide = $erreurs === [];
        }

        if ($demandeValide) {
            $nuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
            $nuitsMinimales = Tarification::dureeMinimale($saisie['arrivee'], $saisie['depart']);
            if ($nuits < $nuitsMinimales) {
                $erreurs[] = "Séjour trop court : au moins $nuitsMinimales nuits sont requises pour cette période.";
            }
        }

        if (
            $demandeValide
            && !Disponnibilite::estLibre($db, $saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])
        ) {
            $erreurs[] = 'Le bungalow est occupé sur cette période.';
        }

        $detail = [];
        $lignes = [];
        if ($erreurs === [] && $prixBase !== null) {
            $sousTotal = 0;
            $hauteSaison = false;
            foreach (Dates::nuits($saisie['arrivee'], $saisie['depart']) as $nuit) {
                $prixNuit = Tarification::prixNuit($prixBase, $nuit);
                $detail[] = [$nuit, $prixNuit];
                $sousTotal += $prixNuit;
                if (Tarification::coefficientSaison($nuit) === 150) {
                    $hauteSaison = true;
                }
            }
            $nbNuits = count($detail);
            $remise = Remise::calculer(
                $sousTotal,
                Remise::pourcentageDuree($nbNuits),
                Remise::pourcentageFidelite($db, $saisie['email'], $jour, $hauteSaison)
            );

            $taxe = Paiement::taxe($saisie['adultes'], $nbNuits);
            $acompte = Paiement::acompte($remise['net'], $saisie['arrivee'], $jour);

            $libelleRemise = $remise['pourcentage'] === 0
                ? 'Remise (aucune)'
                : "Remise ({$remise['type']} {$remise['pourcentage']} %)";

            $lignes = [
                ['Nombre de nuits', (string) $nbNuits],
                ['Sous-total', $sousTotal],
                [$libelleRemise, $remise['montant']],
                ['Net', $remise['net']],
                ['Taxe de séjour (sur place)', $taxe],
                ['Total', $remise['net'] + $taxe],
                ['Acompte', $acompte],
            ];
        }

        return [
            'erreurs' => $erreurs,
            'lignes'  => $lignes,
            'detail'  => $detail,
            'net'     => $remise['net'] ?? 0,
            'taxe'    => $taxe ?? 0,
            'acompte' => $acompte ?? 0,
        ];
    }

    public function devis(): void
    {
        $saisie = $this->demande();
        $jour = $this->jourDuFormulaire();
        $r = $this->calculer($saisie, $jour);

        $this->page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => $r + ['reservable' => $r['erreurs'] === []],
            'message' => $r['erreurs'] === [] ? [
                'type' => 'ok',
                'texte' => 'Demande acceptable : voici votre devis.',
            ] : null,
        ]);
    }

    /** POST /reserver : refait les contrôles et le devis, puis enregistre. */
    public function reserver(): void
    {
        $saisie = $this->demande();
        $jour = $this->jourDuFormulaire();
        $r = $this->calculer($saisie, $jour);
        $message = null;

        if ($r['erreurs'] === []) {
            $enregistree = Reservation::enregistrer(
                Base::ouvrir(), $saisie, $r['net'], $r['taxe'], $r['acompte'], $jour
            );

            if ($enregistree) {
                $message = ['type' => 'ok', 'texte' => 'Réservation enregistrée, acompte versé.'];
            } else {
                $r['erreurs'][] = 'Le bungalow est occupé sur cette période.';
            }
        }

        $this->page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => $r + ['reservable' => false],
            'message' => $message,
        ]);
    }
    public function annuler(string $id): void
    {
        $jour = $this->jourDuFormulaire();
        $idReservation = filter_var($id, FILTER_VALIDATE_INT);

        if ($idReservation === false || $idReservation < 1) {
            $this->page([
                'jour' => $jour,
                'message' => [
                    'type' => 'erreur',
                    'texte' => 'Le numéro de réservation est invalide.',
                ],
            ]);
            return;
        }

        try {
            $resultat = Annulation::annuler(Base::ouvrir(), $idReservation, $jour);
        } catch (DomainException | InvalidArgumentException $exception) {
            $this->page([
                'jour' => $jour,
                'message' => [
                    'type' => 'erreur',
                    'texte' => $exception->getMessage(),
                ],
            ]);
            return;
        }

        $this->page([
            'jour' => $jour,
            'resultat' => [
                'erreurs' => [],
                'lignes' => [
                    ['Jours avant l’arrivée', (string) $resultat['joursAvantArrivee']],
                    ['Saison à l’arrivée', $resultat['hauteSaison'] ? 'Haute' : 'Hors haute saison'],
                    ['Taux de pénalité', $resultat['pourcentage'] . ' %'],
                    ['Pénalité', $resultat['penalite']],
                    ['Remboursement', $resultat['remboursement']],
                    ['Reste dû', $resultat['resteDu']],
                ],
                'detail' => [],
                'reservable' => false,
            ],
            'message' => [
                'type' => 'ok',
                'texte' => 'La réservation a été annulée.',
            ],
        ]);
    }

    public function rechercherDisponibilite(): void
    {
        $donnees = Flight::request()->data;
        $recherche = [
            'id_bungalow' => (string) $donnees->id_bungalow_recherche,
            'nuits' => (string) $donnees->nuits_recherche,
            'debut' => (string) $donnees->debut_recherche,
        ];
        $erreurs = [];
        $idBungalow = filter_var($recherche['id_bungalow'], FILTER_VALIDATE_INT);
        $nuits = filter_var($recherche['nuits'], FILTER_VALIDATE_INT);

        if ($idBungalow === false || $idBungalow < 1) {
            $erreurs[] = 'Choisissez un bungalow valide.';
        }
        if ($nuits === false || $nuits < 1) {
            $erreurs[] = 'Le nombre de nuits doit être un entier positif.';
        }

        $arriveeLibre = null;
        if ($erreurs === []) {
            try {
                $arriveeLibre = RechercheDisponibilite::prochaineArriveeLibre(
                    Base::ouvrir(),
                    $idBungalow,
                    $nuits,
                    $recherche['debut']
                );
            } catch (DomainException | InvalidArgumentException $exception) {
                $erreurs[] = $exception->getMessage();
            }
        }

        $this->page([
            'recherche' => $recherche,
            'rechercheResultat' => [
                'erreurs' => $erreurs,
                'arrivee' => $arriveeLibre,
            ],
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
            'recherche' => [],
            'rechercheResultat' => null,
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
