<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Tarification
{
    private const SAISON_BASSE = 100;
    private const SAISON_MOYENNE = 120;
    private const SAISON_HAUTE = 150;

    public static function coefficientSaison(string $date): int
    {
        $jour = Dates::lire($date);
        if ($jour === null) {
            throw new InvalidArgumentException('La date de la nuit doit être une vraie date au format AAAA-MM-JJ.');
        }

        $moisJour = $jour->format('m-d');

        if (
            self::estDansPeriode($moisJour, '07-15', '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return self::SAISON_HAUTE;
        }

        if (
            self::estDansPeriode($moisJour, '05-01', '07-14')
            || self::estDansPeriode($moisJour, '09-16', '11-30')
        ) {
            return self::SAISON_MOYENNE;
        }

        return self::SAISON_BASSE;
    }

    private static function estDansPeriode(string $date, string $debut, string $fin): bool
    {
        return $date >= $debut && $date <= $fin;
    }
}
