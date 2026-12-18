<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

class Reservation
{
    public static function enregistrer(PDO $db, array $saisie, int $net, int $taxe, int $verse, string $jour): bool
    {
        $db->exec('BEGIN IMMEDIATE');

        try {
            if (!Disponnibilite::estLibre($db, $saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])) {
                $db->exec('ROLLBACK');
                return false;
            }

            $requete = $db->prepare(
                'INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le)
                 VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants, :net, :taxe, :verse, :cree_le)'
            );
            $requete->execute([
                'id_bungalow' => $saisie['id_bungalow'],
                'nom_client'  => $saisie['nom_client'],
                'email'       => $saisie['email'],
                'arrivee'     => $saisie['arrivee'],
                'depart'      => $saisie['depart'],
                'adultes'     => $saisie['adultes'],
                'enfants'     => $saisie['enfants'],
                'net'         => $net,
                'taxe'        => $taxe,
                'verse'       => $verse,
                'cree_le'     => $jour,
            ]);

            $db->exec('COMMIT');
            return true;
        } catch (Throwable $e) {
            $db->exec('ROLLBACK');
            throw $e;
        }
    }
}