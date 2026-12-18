<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

class Remise
{
    public static function pourcentageDuree(int $nbNuits): int{
        if ($nbNuits >= 14){
            return 15;
        }
        if ($nbNuits >= 7){
            return 10;
        }
        return 0;
    }
        public static function pourcentageFidelite(PDO $pdo, string $email, string $jour, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }

        $requete = $pdo->prepare(
            "SELECT COUNT(*) FROM reservation
            WHERE lower(trim(email)) = :email
                AND statut = 'CONFIRMEE'
                AND depart <= :jour"
        );
        $requete->execute([
            'email' => strtolower(trim($email)),
            'jour'  => $jour,
        ]);
        $sejours = (int) $requete->fetchColumn();

        if ($sejours >= 5) {
            return 8;
        }
        if ($sejours >= 2) {
            return 5;
        }
        return 0;
    }

    public static function calculer(int $sousTotal, int $pctDuree, int $pctFidelite): array
    {
        $pourcentage = max($pctDuree, $pctFidelite);

        if ($pourcentage === 0) {
            $type = 'aucune';
        } elseif ($pctDuree >= $pctFidelite) {
            $type = 'longue durée';
        } else {
            $type = 'fidélité';
        }

        $montant = intdiv($sousTotal * $pourcentage + 50, 100);

        return [
            'type'        => $type,
            'pourcentage' => $pourcentage,
            'montant'     => $montant,
            'net'         => $sousTotal - $montant,
        ];
    }
}