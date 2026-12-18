<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Tarification
{
    private const SAISON_BASSE = 100;
    private const SAISON_MOYENNE = 120;
    private const SAISON_HAUTE = 150;
    private const WEEK_END = 120;
    private const SEMAINE = 100;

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

    public static function coefficientWeekEnd(string $date): int
    {
        $jour = Dates::lire($date);
        if ($jour === null) {
            throw new InvalidArgumentException('La date de la nuit doit être une vraie date au format AAAA-MM-JJ.');
        }

        return in_array($jour->format('N'), ['5', '6'], true)
            ? self::WEEK_END
            : self::SEMAINE;
    }

    public static function prixNuit(int $prixBase, string $date): int
    {
        $pourcentage = self::coefficientSaison($date) * self::coefficientWeekEnd($date);

        return intdiv($prixBase * $pourcentage + 5000, 10000);
    }

    private static function estDansPeriode(string $date, string $debut, string $fin): bool
    {
        return $date >= $debut && $date <= $fin;
    }
}
