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
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 |13:11|chatgpt ,think|  j'ai deja fait la class disponnibilité et créé la fonction est libre (puis j ai donné mon code) | modifié - ajout de id$ignore dans la condition if,periode de fermeture  |ajout des regle de reservations apres correction |sortie de resultat attendu correct 'Le bungalow est occupé sur cette période.' |e16781d |
| 2 | 14:11|claude sonnet 5.5 | resumer moi les tache de personne B avec explication sur les fonctions à faire |Règle	Contenu	Méthode possible
R8	Longue durée : 10 % dès 7 nuits, 15 % dès 14	pourcentageDuree(int $nbNuits): int
R9	Fidélité : 5 % dès 2 séjours terminés, 8 % dès 5 ; rien si une nuit est en haute saison	pourcentageFidelite(PDO $pdo, string $email, string $jour, bool $hauteSaison): int
R10	On garde la plus forte ; à égalité, la longue durée	calculer(...) : retourne le type, le pourcentage et le montant | j ai donc creer le fichier Remise.php et appliquer les regles |
C:\S5\MR ROJO\EXAMEN\kit-etudiant-bungalows\bungalows-nosy-be>php -r "require 'src/Remise.php'; foreach ([6,7,13,14] as $n) echo $n, ' : ', Bungalows\Remise::pourcentageDuree($n), PHP_EOL;"
6 : 0
7 : 10
13 : 10
14 : 15 | |
| 3 | | | | | | | |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
