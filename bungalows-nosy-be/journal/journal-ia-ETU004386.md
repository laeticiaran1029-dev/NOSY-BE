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
| 1 | 13h11 | ChatGPT, mode Think | Vérifier et corriger ma classe `Disponnibilite` et ma fonction `estLibre()`. | Modifiée | Gestion de `$idIgnore` et correction des conditions de chevauchement. | Période déjà occupée : le message de refus s'affiche. | `e16781d` |
| 2 | Vers 13h |claude, Sonnet 5.5 | Expliquer R2, relire et tester ma classe, brancher son appel dans la page. | Gardée et adaptée | Écriture de la classe, suppression de la ligne vide avant `<?php`, ajout de l'appel. | 7 cas testés avec un script fourni par l'IA. | `59011bb`, `6351d80` |
| 3 | 14h11 |claude, Sonnet 5.5 | Écrire la règle R8. | Gardée : code proposé par l'IA. | Faute de frappe corrigée (17 au lieu de 7). | Test avec 6, 7, 13 et 14 nuits. | `757b76f` |
| 4 | Vers 14h30 |claude, Sonnet 5.5 | Écrire la règle R9 et corriger les erreurs. | Gardée : code proposé par l'IA. | Ligne `fetchColumn()` ajoutée, doublons supprimés. | Script fourni par l'IA : 7 cas sur 7 réussis. | `f8d8c39` |
| 5 | 14:53|claude, Sonnet 5.5 ,chatgpt mode think|,ecrire la requete de calculer(), Écrire la règle R10. | Gardée : code proposé par l'IA. | copier dans le projet| Remises des cas C, D, D2, E et F comparées au sujet. | `955a478` |
| 6 | 14h59 | claude, Sonnet 5.5 | Expliquer et écrire la règle R11 (taxe de séjour). | Gardée : code de `taxe()` proposé par l'IA, avec l'explication. | (à préciser, ou « aucune ») | Taxe des cas B, D, D2, F et H : 28 000, 30 000, 20 000, 28 000, 24 000. | `1a34cd1` |
| 7 | 15:17| claude, Sonnet 5.5 | Écrire la règle R12 (acompte). | Gardée : code de `acompte()` proposé par l'IA. | (à préciser, ou « aucune ») | Cas A, B, D, D2, F et G comparés au sujet. | `63c32bc` |
| 8 | HEURE_R15 | claude, Sonnet 5.5 | Écrire la réservation protégée et la route `POST /reserver`. | Gardée : code de `Reservation.php` proposé par l'IA ; `AccueilController.php` et `index.php` modifiés directement par l'IA. | (à préciser, ou « aucune ») | Test par l'IA sur une copie du projet : réservation puis refus. | `15d9fba` |
| 9 | 16h00 | claude, Sonnet 5.5 | Écrire et tester le script de preuve de concurrence. | Gardée : code de `concurrence.php` proposé par l'IA. | Déplacement du fichier à la racine. | Script lancé : 2 réservations sans verrou, 1 avec. | `84939bd` |
| 10 | 16h12 | claude, Sonnet 5.5 | Répondre à la question 7 sur la double réservation. | Gardée : réponse écrite par l'IA dans `NOTES.md`. | Aucune | Comparée au résultat de `concurrence.php`. | `7431f5f` |
| 11 | 16:14| claude, Sonnet 5.5 | Répondre aux questions 3 et 4. | Gardée : réponses écrites par l'IA dans `NOTES.md`. | Aucune | Comparées aux exigences R9 à R11. | `7431f5f` |
| 13 | HEURE | claude, Sonnet 5.5 | Relire `Annulation.php` pour la relecture croisée. | Gardée : remarque proposée par l'IA. | (à préciser, ou « aucune ») | Jeux d'essai d'annulation lancés par l'IA sur une base en mémoire. |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
