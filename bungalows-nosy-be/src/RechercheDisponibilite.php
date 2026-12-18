<?php
declare(strict_types=1);

namespace Bungalows;

use DomainException;
use InvalidArgumentException;
use PDO;

final class RechercheDisponibilite
{
    public static function prochaineArriveeLibre(
        PDO $db,
        int $idBungalow,
        int $nuits,
        string $debutRecherche
    ): ?string {
        if ($idBungalow < 1 || $nuits < 1) {
            throw new InvalidArgumentException('Choisissez un bungalow et un nombre de nuits positif.');
        }

        $dateDebut = Dates::lire($debutRecherche);
        if ($dateDebut === null) {
            throw new InvalidArgumentException('La date de début doit être une vraie date au format AAAA-MM-JJ.');
        }

        $bungalow = $db->prepare('SELECT 1 FROM bungalow WHERE id = :id');
        $bungalow->execute(['id' => $idBungalow]);
        if ($bungalow->fetchColumn() === false) {
            throw new DomainException('Le bungalow sélectionné n’existe pas.');
        }

        $limiteRecherche = $dateDebut->modify('+1 year')->format('Y-m-d');
        for ($arrivee = $debutRecherche; $arrivee < $limiteRecherche; $arrivee = Dates::ajouter($arrivee, 1)) {
            $depart = Dates::ajouter($arrivee, $nuits);
            if (Disponnibilite::estLibre($db, $idBungalow, $arrivee, $depart)) {
                return $arrivee;
            }
        }

        return null;
    }
}
