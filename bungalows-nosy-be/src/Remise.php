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
}