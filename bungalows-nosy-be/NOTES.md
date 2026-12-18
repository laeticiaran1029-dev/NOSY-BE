# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions
1. La condition :  'arrivee' => $dateArrivee,
                    'depart' => $dateDepart
2. La disponibilité doit accepter une arrivée le jour du depart d'un autre client, car le premier client quitte le bungalow le meme jour. Le deuxième client peut donc arriver le meme jour, car le jour du depart ne compte pas comme une nuit dans le séjour.
3. « Non cumulable » (R10) : le client a droit aux deux remises, mais seule la plus forte s'applique. « Non applicable » (R9) : la remise de fidélité n'existe pas si une nuit est en haute saison.
4. La taxe n'est comptée que sur les 7 premières nuits : 2 000 Ar × 2 adultes × 7 = 28 000 Ar.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
