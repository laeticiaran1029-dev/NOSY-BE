# Notes du binôme

**Binôme :** Ny Aina Lucas RAKOTOMILIARISON et Maeva Laeticia RANAIVOSON
**Groupe / classe :** p18 Groupe A et Groupe B

## Répartition du travail

| Niveau | Personne A                                                                            | Personne B                                    |
| ------ | ------------------------------------------------------------------------------------- | --------------------------------------------- |
| 1      | Validation des dates, de la capacité, de la durée et du nombre d'adultes (R1, R3, R4) | Disponibilité (R2)                            |
| 2      | Saisons, majoration week-end et séjour minimal (R5 à R7)                              | Remises, taxe de séjour et acompte (R8 à R12) |
| 3      | Annulation et pénalités (R13, R14)                                                    | Réservation sûre et concurrence (R9, R15)     |

## Architecture choisie

| Classe              | Rôle                                                                                                           |
| ------------------- | -------------------------------------------------------------------------------------------------------------- |
| `Base`              | Ouvre les connexions SQLite et initialise le schéma et les données de démonstration.                           |
| `Dates`             | Valide et manipule les dates, calcule les écarts et énumère les nuits d'un séjour.                             |
| `Validation`        | Contrôle les dates (R1), la capacité (R3), la durée maximale et le nombre d'adultes (R4).                      |
| `Disponnibilite`    | Vérifie en base les réservations confirmées et les périodes de fermeture qui bloquent un bungalow (R2).        |
| `Tarification`      | Détermine le coefficient de saison, le prix des nuits avec majoration week-end et la durée minimale (R5 à R7). |
| `Remise`            | Calcule les remises de durée et de fidélité et choisit celle qui s'applique (R8 à R10).                        |
| `Paiement`          | Calcule la taxe de séjour et l'acompte (R11, R12).                                                             |
| `Annulation` | Calcule la pénalité, le remboursement et le reste dû, puis annule logiquement une réservation (R13, R14). |
<<<<<<< HEAD
| `Reservation` | Vérifie la disponibilité et enregistre dans la même transaction (R15). |
| `AccueilController` | Traite les routes de la page, du devis et de l'annulation, appelle les règles métier et transmet le résultat à la vue. |
=======
| `RechercheDisponibilite` | Cherche la première arrivée libre pour une durée donnée, sur un horizon d'un an (bonus A). |
| `AccueilController` | Traite les routes de la page, du devis, de l'annulation et de recherche de disponibilité, puis transmet les résultats à la vue. |
>>>>>>> 7c4f073 (bonus : classe RechercheDisponibilite)

## Cas limites repérés (au moins 5)

| N°  | Exigence | Cas limite                                                                                   | Décision prise                                                                                                                                                     | Comment vérifié                                                                                                                                              |
| --- | -------- | -------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| 1   | R1       | Arrivée le 30 février 2027.                                                                  | Refuser la date; ne pas ajouter de refus de capacité ou de durée si une date est invalide.                                                                         | Vérification directe de `Validation::validerDates` : un seul refus pour les dates invalides.                                                                 |
| 2   | R3       | 2 adultes et 5 enfants dans Vanille (capacité 4).                                            | Arrondir les enfants au supérieur : 3 places enfants, donc 5 places requises; refuser.                                                                             | Vérification directe de `Validation::validerCapacite` : un refus de capacité.                                                                                |
| 3   | R4       | Séjour de 30 nuits puis de 31 nuits; demande sans adulte.                                    | 30 nuits est permis; 31 nuits est refusé. L'absence d'adulte est également signalée, avec les autres refus R3/R4 éventuels.                                        | Vérification directe de `Validation::validerDureeEtAdultes` : 30 nuits sans refus; 31 nuits et 0 adulte donnent deux refus.                                  |
| 4   | R5, R6   | Nuit du 14 juillet puis du 15 juillet; vendredi en basse saison et vendredi en haute saison. | Le 14 juillet est moyen (120 %), le 15 juillet est haut (150 %); le vendredi ajoute 20 %, multiplicativement.                                                      | Vérification directe : Vanille à 180 000 Ar donne 180 000 Ar le jeudi 4 février, 216 000 Ar le vendredi 5 février et 324 000 Ar le vendredi 16 juillet 2027. |
| 5   | R7       | Séjour du 23 au 24 décembre, puis du 24 au 25 décembre.                                      | Le départ n'est pas une nuit : le premier séjour n'inclut pas la nuit du 24 et a le minimum haute saison de 3 nuits; le second inclut cette nuit et exige 5 nuits. | Vérification directe de `Tarification::dureeMinimale` : respectivement 3 et 5 nuits minimales.                                                               |

## Table de décision de l'annulation

| Taux de pénalité | Hors haute saison                | Haute saison                     |
| ---------------- | -------------------------------- | -------------------------------- |
| 0 %              | 14 jours ou plus                 | 28 jours ou plus                 |
| 30 %             | 7 à 13 jours                     | 14 à 27 jours                    |
| 70 %             | 2 à 6 jours                      | 4 à 13 jours                     |
| 100 %            | 0 ou 1 jour, ou arrivée dépassée | 0 à 3 jours, ou arrivée dépassée |

Pour R14, la saison est déterminée uniquement par la nuit d'arrivée. Si l'arrivée est en haute saison, les seuils de jours sont doublés.

## Réponses aux questions
1. La condition : `arrivee < :depart AND depart > :arrivee`. Deux séjours se chevauchent si chacun commence avant la fin de l'autre.
2. La disponibilité doit accepter une arrivée le jour du depart d'un autre client, car le premier client quitte le bungalow le meme jour. Le deuxième client peut donc arriver le meme jour, car le jour du depart ne compte pas comme une nuit dans le séjour.
3. « Non cumulable » (R10) : le client a droit aux deux remises, mais seule la plus forte s'applique. « Non applicable » (R9) : la remise de fidélité n'existe pas si une nuit est en haute saison.
4. La taxe n'est comptée que sur les 7 premières nuits : 2 000 Ar × 2 adultes × 7 = 28 000 Ar.
5. Le 14 juillet est en saison moyenne : 13 jours tombe dans le palier 7 à 13, soit 30 %. Le 15 juillet est en haute saison : les seuils sont doublés (R14), 13 jours tombe dans le palier 4 à 13, soit 70 %.
6. Avec `DELETE`, la gérante perdrait la trace de l'annulation, par exemple la pénalité, le remboursement et la date d'annulation, ainsi que les coordonnées du client.
7. Double réservation sans verrou : A vérifie (libre) → B vérifie (libre) → A insère → B insère. Avec `BEGIN IMMEDIATE`, A verrouille l'écriture avant de vérifier : B doit attendre (ou reçoit « database is locked »), puis voit le bungalow occupé.

## Bogue le plus instructif

- **Symptôme :** une arrivée le jour du départ d'un autre client (Ylang, 16 → 18 janvier) était refusée « occupé ».
- **Cause :** la requête de disponibilité utilisait `depart >= :arrivee` au lieu de `depart > :arrivee`.
- **Pourquoi c'est faux :** le jour du départ n'est pas une nuit, les deux séjours n'ont aucune nuit en commun.
- **Correction :** remplacer `>=` par `>` dans `Disponnibilite::estLibre()`.
- **Leçon :** tester les cas limites, où les dates se touchent.
