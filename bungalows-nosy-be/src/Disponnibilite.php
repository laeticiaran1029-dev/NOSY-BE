<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

class Disponnibilite
{
    public static function estLibre(
        PDO $pdo,
        int $idBungalow,
        string $dateArrivee,
        string $dateDepart,
        ?int $idIgnore = null
    ): bool {

        // Vérifier les réservations
        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE id_bungalow = :id
            AND statut = 'CONFIRMEE'
            AND arrivee < :depart
            AND depart >= :arrivee
        ";

        if ($idIgnore !== null) {
            $sql .= " AND id != :ignore";
        }

        $requete = $pdo->prepare($sql);

        $parametres = [
            'id' => $idBungalow,
            'arrivee' => $dateArrivee,
            'depart' => $dateDepart
        ];

        if ($idIgnore !== null) {
            $parametres['ignore'] = $idIgnore;
        }

        $requete->execute($parametres);

        $nombreReservations = (int) $requete->fetchColumn();

        // Si une réservation existe, le bungalow est occupé
        if ($nombreReservations > 0) {
            return false;
        }

        // Vérifier les périodes de fermeture
        $sql = "
            SELECT COUNT(*)
            FROM fermeture
            WHERE id_bungalow = :id
            AND debut < :depart
            AND fin > :arrivee
        ";

        $requete = $pdo->prepare($sql);

        $requete->execute([
            'id' => $idBungalow,
            'arrivee' => $dateArrivee,
            'depart' => $dateDepart
        ]);

        $nombreFermetures = (int) $requete->fetchColumn();

        return $nombreFermetures === 0;
    }
}
