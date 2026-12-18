<?php
declare(strict_types=1);

namespace Bungalows;

class Paiement
{

    public static function taxe(int $adultes, int $nbNuits): int
    {
        return 2000 * $adultes * min($nbNuits, 7);
    }
    
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        $acompte = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($acompte, $net);
    }
}