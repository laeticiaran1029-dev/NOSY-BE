# Journal de bord individuel

**Nom et prénom :** RANAIVOSON Maeva Laeticia
**Numéro étudiant :** ETU4386
**Binôme avec :** RAKOTOMILIARISON Ny Aina Lucas(ETU3916)


## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h21 | 1 | Disponibilité (R2) et son appel | `6351d80` | Période déjà occupée : refus | Appel oublié au départ, puis ajouté. |
| 2 | 18/12 14h14 | 2 | Remise de longue durée (R8) | `757b76f` | 6 nuits : 0 % ; 7 et 13 : 10 % ; 14 : 15 % | Faute de frappe (17 au lieu de 7) corrigée. |
| 3 | 18/12 14h33 | 2 | Remise de fidélité (R9) | `f8d8c39` | Faly : 8 % ; Rakoto : 5 % ; haute saison : aucune | Ligne `fetchColumn()` oubliée, corrigée. |
| 4 | 18/12 14h48 | 2 | Non-cumul des remises (R10) | `955a478` | C : 133 200 ; D : 74 880 ; D2 : 46 800 ; E : aucune ; F : 555 000 | À égalité, la longue durée. |
| 5 | 18/12 15h00 | 2 | Taxe de séjour (R11) | `1a34cd1` | B : 28 000 ; D : 30 000 ; D2 : 20 000 ; F : 28 000 ; H : 24 000 | 7 nuits au maximum. |
| 6 | 18/12 15h15 | 2 | Acompte (R12) | `63c32bc` | A : 184 000 ; B : 360 000 ; D : 259 000 ; D2 : 267 000 ; F : 944 000 ; G : 2 340 000 | Arrondi au millier supérieur. |
| 7 | 18/12 15h21 | 2 | Affichage du devis complet | `d8e4e69` | Ylang 8→15/02 : net 799 200, acompte 240 000 | Appel des remises, de la taxe et de l'acompte. |
| 8 | 18/12 15h29 | 2 | Réponses aux questions 3 et 4 | `d6854b4` | Comparées aux règles R9 à R11 | |
| 9 | 18/12 15h44 | 1 | Correction de la disponibilité (R2) | `680ca12` | Arrivée le jour d'un départ : acceptée | `>=` remplacé par `>`. |
| 10 | 18/12 15h51 | 3 | Réservation protégée (R15) | `15d9fba` | Vanille 8→15/02 : enregistrée, puis refusée (occupé) | `BEGIN IMMEDIATE`. |
| 11 | 18/12 15h59 | 3 | Preuve de concurrence | `84939bd`, `b3a2448` | Sans verrou : 2 réservations ; avec verrou : 1 | Fichier déplacé de `src/` à la racine. |
| 12 | 18/12 16h08 | 3 | Réponse à la question 7 | `7431f5f` | Comparée à `concurrence.php` | |
| 13 | 18/12 16h34 | Bonus | Déclencheur (bonus B) | `7c319a7` | Second `INSERT` refusé : `CHEVAUCHEMENT` | |
| 14 | 18/12 16h34 | 3 | Notes et relectures croisées | `7c319a7` | Relecture des notes | Questions 1, 5, 6 et bogue. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `5ed8f0a` | Un nombre d'enfants négatif n'est pas refusé : 3 adultes et -4 enfants passent le contrôle de capacité d'un bungalow de 2 places. Ajouter un refus. | |
| 2 | `8c65db5` | La haute saison est testée avec `=== 150` en dehors de `Tarification`, car la constante est privée. Ajouter une méthode `estHauteSaison()` dans `Tarification`. | |
| 3 | `2bf047b` | Les montants et les refus sont conformes aux jeux d'essai. Le contrôle `statut !== 'CONFIRMEE'` (lignes 30 à 32) n'est jamais atteint, car la table n'autorise que `CONFIRMEE` et `ANNULEE` : on peut le supprimer. | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `f0d161f` |
| 2 | `niveau-2` | `d6854b4`|
| 3 | `niveau-3` | `f0d161f3518ebbd39b0cd6ad396d504b52e57d7b`|

