# Journal de bord individuel

**Nom et prénom :** RAKOTOMILIARISON Ny Aina Lucas
**Numéro étudiant :** ETU3916
**Binôme avec :** NOM Prénom (ETU0000)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure | Niveau  | Tâche réalisée                      | Hash du commit | Jeu d'essai vérifié                                                 | Remarque                                      |
| --- | ------------- | ------- | ----------------------------------- | -------------- | ------------------------------------------------------------------- | --------------------------------------------- |
| 0   | 18/12 12h18   | 1       | COntrole de date (R1)               | `bc1603b`      | Vanille	30 février 2027 → 4 mars 2027  refus                        |                                               |
| 1   | 18/12 12:59   | 1       | Controle de capacité (R3)           | `213f889`      | Vanille	10 → 13 février 2027	2 / 5  refus                           |                                               |
| 2   | 18/12 13:16   | 1       | Controle de durée et nb adulte (R4) | `5ed8f0a`      | Vanille	10 février → 13 mars 2027 refus                             |                                               |
| 3   | 18/12 14:19   | 2       | Tarification saison (R5)            | `5d1c07b`      | Vanille, 4 → 7 février 2027, inconnu                                | On conde en dure les coefficient              |
| 4   | 18/12 14:33   | 2       | Tarification weekend (R6)           | `8c9e506`      | Vanille, 4 → 7 février 2027, inconnu                                | On conde en dure les coefficient              |
| 5   | 18/12 14:48   | 2       | durée de sejour mini (R7)           | `8c65db5`      | test s  ur 24 au 26 decembre                                        |                                               |
| 6   | 18/12 16:13   | 3       | Annulation                          | `bf047bc`      | Rakoto (Ylang, 10 → 14 janvier 2027, net 456 000, versé 137 000)	27 | il y a vait pas de choix du date d'annulation |
| 7   | 18/12 16:13   | bonus A | form de recherche                   | `494c03f`      | -                                                                   |
| 8   | 18/12 16:40   | bonus A | recherche dispo                     | `27650bb`      | -                                                                   |



## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre              | Suite donnée (hash) |
| ------ | --------- | ------------------------------------- | ------------------- |
| 1      | `6351d80` | verifie si les conditions sont exacte | -                   |
| 2      | `63c32bc` | pas de remarque                       | -                   |
| 3      | `7431f5f` | lecture et test                       | -                   |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash      |
| ------ | ------------- | --------- |
| 1      | `niveau-1`    | `f0d161f` |
| 2      | `niveau-2`    | `d6854b4` |
| 3      | `niveau-3`    |           |
