<?php
declare(strict_types=1);

namespace Bungalows;

class Paiement
{

    public static function taxe(int $adultes, int $nbNuits): int
    {
        return 2000 * $adultes * min($nbNuits, 7);
    }
}