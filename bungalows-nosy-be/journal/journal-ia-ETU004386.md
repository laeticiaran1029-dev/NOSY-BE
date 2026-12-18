# Journal d'usage de l'IA individuel

**Nom et prénom :** RANAIVOSON Maeva Laeticia
**Numéro étudiant :** ETU004386
**Binôme avec :** RAKOTOMILIARISON Ny Aina Lucas(ETU3916)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h11 | ChatGPT, mode Think | Vérifier et corriger `estLibre()`. | Modifiée | Gestion de `$idIgnore`, conditions de chevauchement. | Refus d'une période occupée. | `e16781d` |
| 2 | 13h18 | claude, Sonnet 5.5 | Expliquer R2, tester ma classe, brancher son appel. | Gardée et adaptée | Écriture de la classe, ligne vide supprimée, appel ajouté. | 7 cas avec un script de l'IA. | `59011bb`, `6351d80` |
| 3 | 14h14 | claude, Sonnet 5.5 | Écrire la règle R8. | Gardée | Faute de frappe corrigée. | 6, 7, 13 et 14 nuits. | `757b76f` |
| 4 | 14h33 | claude, Sonnet 5.5 | Écrire la règle R9. | Gardée | Ligne ajoutée, doublons supprimés. | Script de l'IA : 7 cas sur 7. | `f8d8c39` |
| 5 | 14h48 | claude, Sonnet 5.5 et ChatGPT, mode Think | Écrire `calculer()` (règle R10). | Gardée | Code copié dans le projet. | Cas C, D, D2, E et F. | `955a478` |
| 6 | 15h00 | claude, Sonnet 5.5 | Expliquer et écrire la règle R11. | Gardée | Aucune | Cas B, D, D2, F et H. | `1a34cd1` |
| 7 | 15h15 | claude, Sonnet 5.5 | Écrire la règle R12. | Gardée | Aucune | Cas A, B, D, D2, F et G. | `63c32bc` |
| 8 | 15h21 | claude, Sonnet 5.5 | Appeler mes fonctions dans `devis()`. | Gardée | Aucune | Devis affiché dans la page. | `d8e4e69` |
| 9 | 15h29 | claude, Sonnet 5.5 | Répondre aux questions 3 et 4. | Gardée : réponses de l'IA. | Aucune | Comparées à R9, R10 et R11. | `d6854b4` |
| 10 | 15h44 | claude, Sonnet 5.5 | Repérer et expliquer l'erreur `>=` de R2. | Gardée | `>=` remplacé par `>`. | Cas du départ le jour d'une arrivée. | `680ca12` |
| 11 | 15h51 | claude, Sonnet 5.5 | Écrire la réservation protégée et `POST /reserver`. | Gardée : contrôleur et route modifiés par l'IA. | Création de `Reservation.php`. | Test de l'IA sur une copie. | `15d9fba` |
| 12 | 15h59 | claude, Sonnet 5.5 | Écrire le script de concurrence. | Gardée | Fichier déplacé à la racine. | 2 réservations sans verrou, 1 avec. | `84939bd` |
| 13 | 16h08 | claude, Sonnet 5.5 | Répondre à la question 7. | Gardée : réponse de l'IA. | Aucune | Comparée à `concurrence.php`. | `7431f5f` |
| 14 | 16h34 | claude, Sonnet 5.5 | Compléter les notes (questions 1, 5, 6, bogue, architecture). | Gardée : textes de l'IA. | Aucune | Relecture des notes. | `7c319a7` |
| 15 | 16h34 | claude, Sonnet 5.5 | Écrire le déclencheur et la réponse bonus. | Gardée | Conditions `NEW.` complétées par moi. | Second `INSERT` refusé. | `7c319a7` |
| 16 | 16h34 | claude, Sonnet 5.5 | Relire le code de Lucas. | Gardée : remarques de l'IA. | Aucune | Jeux d'essai d'annulation lancés par l'IA. | `7c319a7` |


## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :non
2. Une chose comprise grâce à elle : ecrire les fonctions , route appeler dans index.php
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : 
   

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
