# Journal de bord individuel

**Nom et prénom :** RANAIVOSON Maeva Laeticia
**Numéro étudiant :** ETU4386
**Binôme avec :** RAKOTOMILIARISON Ny Aina Lucas(ETU3916)


## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h37 | 1 | Disponibilité (R2) | `6351d80` | Même bungalow et mêmes dates : refus si la période est déjà occupée. | J'avais oublié de modifier l'appel de la fonction d'erreur dans `AccueilController.php`. Je pensais donc que ma fonction ne fonctionnait pas. |
| 2 | 18/12 14h14 | 2 | Remise de longue durée (R8) | `757b76f` | 6 nuits : 0 %, 7 : 10 %, 13 : 10 %, 14 : 15 % | Faute de frappe (17 au lieu de 7) repérée par le test et corrigée. |
| 3 | 18/12 14h31 | 2 | Remise de fidélité (R9) | `1fd1187` | Pourcentage des cas D (Faly) : 8 %, D2 (Rakoto) : 5 %, E (Faly, haute saison) : aucune | Ligne `fetchColumn()` oubliée et lignes collées en double, corrigées. |
| 4 | 18/12 HEURE_R10 | 2 | Non-cumul des remises (R10) | `955a478` | Remises des cas C : 133 200, D : 74 880, D2 : 46 800, E : aucune, F : 555 000 | On garde la remise la plus forte ; à égalité, la longue durée. |
| 5 | 18/12 14h59 | 2 | Taxe de séjour (R11) | `1a34cd1` | Cas B : 28 000 ; D : 30 000 (enfant exonéré) ; D2 : 20 000 ; F : 28 000 (14 nuits, 7 comptées) ; H : 24 000 | La taxe n'est pas remisée et se paie sur place. |
| 6 | 18/12 15:17 | 2 | Acompte (R12) | `63c32bc` | Acompte des cas A : 184 000 ; B : 360 000 ; D : 259 000 ; D2 : 267 000 ; F : 944 000 ; G : 2 340 000 (arrivée dans moins de 7 jours) | 30 % du net arrondi au millier supérieur, sans dépasser le net. |
| 7 | 18/12 15:52 | 3 | Réservation protégée par transaction et route `POST /reserver` (R15) | `15d9fba` | Vanille 8→15/02 : réservation enregistrée (net 1 198 800, versé 360 000), seconde demande refusée (occupé) | `BEGIN IMMEDIATE`, puis `COMMIT` ou `ROLLBACK`. |
| 8 | 18/12 16h00 | 3 | Preuve de concurrence `concurrence.php` (R15) | `84939bd` | Sans verrou : 2 réservations ; avec `BEGIN IMMEDIATE` : seconde demande refusée, 1 réservation | Fichier d'abord créé dans `src/`, puis déplacé à la racine. |
| 9 | 18/12 16h12 | 3 | Réponse à la question 7 dans `NOTES.md` | `7431f5f` | Séquence vérifiée avec `concurrence.php` | Double réservation sans verrou, évitée avec `BEGIN IMMEDIATE`. |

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
| 3 | `niveau-3` | |

