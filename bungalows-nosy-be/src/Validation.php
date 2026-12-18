<?php
declare(strict_types=1);

namespace Bungalows;

class Validation
{
    public static function validerDates(string $arrivee, string $depart, string $jour): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null) {
            return ['Les dates d’arrivée et de départ doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $dateDuJour = Dates::lire($jour);
        if ($dateDuJour === null) {
            return ['La date du jour de simulation doit être une vraie date au format AAAA-MM-JJ.'];
        }

        $erreurs = [];

        if ($dateArrivee < $dateDuJour) {
            $erreurs[] = 'La date d’arrivée ne peut pas être dans le passé.';
        }

        if ($dateDepart <= $dateArrivee) {
            $erreurs[] = 'La date de départ doit être strictement après la date d’arrivée.';
        }

        return $erreurs;
    }

    public static function validerCapacite(int $adultes, int $enfants, int $capacite): array
    {
        $placesEnfants = intdiv($enfants, 2) + ($enfants % 2 > 0 ? 1 : 0);
        $placesNecessaires = $adultes + $placesEnfants;

        if ($placesNecessaires > $capacite) {
            return ["Capacité dépassée : cette demande nécessite $placesNecessaires places, mais le bungalow n’en offre que $capacite."];
        }

        return [];
    }

    public static function validerDureeEtAdultes(string $arrivee, string $depart, int $adultes): array
    {
        $erreurs = [];

        if (Dates::ecartJours($arrivee, $depart) > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        if ($adultes < 1) {
            $erreurs[] = 'La demande doit comprendre au moins un adulte.';
        }

        return $erreurs;
    }
}
