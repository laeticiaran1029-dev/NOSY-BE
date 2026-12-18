# Journal d'usage de l'IA individuel

**Nom et prénom :** RANAIVOSON Maeva Laeticia  
**Numéro étudiant :** ETU004386  
**Binôme avec :** RAKOTOMILIARISON Ny Aina Lucas (ETU3916)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h11 | ChatGPT, mode Think | Vérifier et corriger ma classe `Disponibilite` et ma fonction `estLibre()` à partir de mon code. | Modifiée | Ajout de la gestion de `$idIgnore` et correction des conditions de chevauchement des réservations et des fermetures. | Test d'une période déjà occupée : le message « Le bungalow est occupé sur cette période. » s'affiche correctement. | `e16781d` |
| 2 | 14h11 | Claude, Sonnet 5.5 | Résumer les tâches de la personne B du niveau 2 et expliquer les fonctions à réaliser. | Gardée et adaptée | Création du fichier `Remise.php` et implémentation de la règle de calcul du pourcentage selon la durée du séjour. | Test PHP avec les durées 6, 7, 13 et 14 jours : résultats obtenus respectivement 0, 10, 10 et 15. | `60c247fd` |

## Bilan personnel

1. **Un cas où l'IA s'est trompée, et comment je l'ai repéré :**  
   J'ai vérifié les propositions de l'IA avec mes propres tests pour m'assurer que les résultats correspondaient aux règles demandées.

2. **Une chose comprise grâce à elle :**  
   J'ai mieux compris comment vérifier la disponibilité d'un bungalow et comment calculer le pourcentage de remise selon la durée du séjour.

3. **Une règle que je sais maintenant expliquer sans elle :**  
   La règle de disponibilité : deux réservations se chevauchent lorsqu'elles ont au moins une nuit en commun. Une arrivée le jour du départ d'un autre client est autorisée.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.