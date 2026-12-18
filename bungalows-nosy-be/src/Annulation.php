<?php
declare(strict_types=1);

namespace Bungalows;

use DomainException;
use InvalidArgumentException;
use PDO;

final class Annulation
{

    public static function annuler(PDO $db, int $idReservation, string $dateAnnulation): array
    {
        $jourAnnulation = Dates::lire($dateAnnulation);
        if ($jourAnnulation === null) {
            throw new InvalidArgumentException('La date d’annulation doit être une vraie date au format AAAA-MM-JJ.');
        }

        $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $requete->execute(['id' => $idReservation]);
        $reservation = $requete->fetch();

        if ($reservation === false) {
            throw new DomainException('Cette réservation est inconnue.');
        }
        if ($reservation['statut'] === 'ANNULEE') {
            throw new DomainException('Cette réservation a déjà été annulée.');
        }
        if ($reservation['statut'] !== 'CONFIRMEE') {
            throw new DomainException('Cette réservation ne peut pas être annulée.');
        }

        $arrivee = Dates::lire((string) $reservation['arrivee']);
        $depart = Dates::lire((string) $reservation['depart']);
        if ($arrivee === null || $depart === null || $depart <= $arrivee) {
            throw new DomainException('Les dates enregistrées pour cette réservation sont invalides.');
        }
        if ($jourAnnulation >= $depart) {
            throw new DomainException('Cette réservation ne peut plus être annulée à partir du jour du départ.');
        }

        $joursAvantArrivee = Dates::ecartJours($dateAnnulation, (string) $reservation['arrivee']);
        $hauteSaison = Tarification::coefficientSaison((string) $reservation['arrivee']) === 150;
        $pourcentage = self::pourcentagePenalite($joursAvantArrivee, $hauteSaison);
        $penalite = intdiv((int) $reservation['net'] * $pourcentage + 50, 100);
        $remboursement = max(0, (int) $reservation['verse'] - $penalite);
        $resteDu = max(0, $penalite - (int) $reservation['verse']);

        $miseAJour = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE',
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :annulee_le
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $miseAJour->execute([
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'annulee_le' => $dateAnnulation,
            'id' => $idReservation,
        ]);

        if ($miseAJour->rowCount() !== 1) {
            throw new DomainException('Cette réservation a déjà été annulée.');
        }

        return [
            'joursAvantArrivee' => $joursAvantArrivee,
            'hauteSaison' => $hauteSaison,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'resteDu' => $resteDu,
        ];
    }

    private static function pourcentagePenalite(int $joursAvantArrivee, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return match (true) {
                $joursAvantArrivee >= 28 => 0,
                $joursAvantArrivee >= 14 => 30,
                $joursAvantArrivee >= 4 => 70,
                default => 100,
            };
        }

        return match (true) {
            $joursAvantArrivee >= 14 => 0,
            $joursAvantArrivee >= 7 => 30,
            $joursAvantArrivee >= 2 => 70,
            default => 100,
        };
    }
}
