# Journal d'usage de l'IA individuel

**Nom et prénom :** LOVASOA Celina
**Numéro étudiant :** ETU4372
**Binôme avec :** TIAVINA Anjaranomena (ETU3955)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 12h45 | GitHub Copilot  | Aide à préparer le contrôle de disponibilité R2 et à corriger l'état Git des journaux | Gardée | Aucune pour l'instant | Relecture de l'état Git (`git status`, `git log`) ; classe et route exécutées sur le jeu d'essai du TP (15 cas conformes) | `e016329` |
| 2 | 18/12 14h24| GitHub Copilot | Aide pour créer `Remises.php` (R8–R12) et le tester sur les cas A à H | Modifiée | Calcul de l'acompte corrigé : `intdiv($net * 30 + 9999, 10000)` remplacé par `intdiv($net * 30 + 99999, 100000)` | Cas A à H et D2 du TP exécutés sur la classe : 9 cas sur 9 conformes après correction (8 sur 9 faux avant) | `9de3452` |
| 3 | 18/12 15h05| GitHub Copilot | Aide pour vérifier `ReservationSecurisee` et créer `concurrence.php` | Gardée | Aucune | Classe exécutée sur base en mémoire (réservation, double réservation, fermeture, séjour minimal) ; script de concurrence lancé sur une copie | `6fc2570`, `d3357c7` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
