# Journal de bord individuel

**Nom et prénom :** TIAVINA anjaranomena
**Numéro étudiant :** ETU003955
**Binôme avec :** LOVASOA Celina (ETU004372)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 a 12h52 | 1 | Validation R1, R3 et R4 | `d359d3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 a 13:56 | 2 | Préparation du calcul des tarifs (R5 à R7) | 
086f4b3 | Début du niveau 2 |
| 2 | 18/12 a 14:02 | 2 | Calcul des saisons et des prix par nuit (R5–R6) | `bd30a46` | Vanille : 4 fév. = 180 000 Ar, 5 fév. = 216 000 Ar, 16 juil. = 324 000 Ar | Prix calculés par nuit avec arrondi entier |
| 3 |  | 2 | Réponses aux questions 3 et 4 sur les remises et la taxe (R9–R11) | À compléter après commit | Aucun nouvel essai indiqué | Explication ajoutée à `tp-etudiant.md` |
| 4 |  | 3 | Réponses aux questions 5 à 7 et bonus ; complétion de `NOTES.md` | À compléter après commit | Pas de nouvel essai consigné | Réponses préparées à partir des règles et cas du TP ; vérifier les cas en application |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `e016329` | La disponibilité utilise bien des bornes strictes et ignore les réservations annulées ; j'ai rapproché les cas de borne de son journal de tests | Aucune correction demandée |
| 2 | `9de3452` | Le calcul distingue fidélité non applicable en haute saison et remise écartée par non-cumul ; les exemples A à H sont consignés comme vérifiés dans le journal de Celina | Aucune correction demandée |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `ef48f99` |
| 2 | `niveau-2` | `efbca2a` |
| 3 | `niveau-3` | `1bf82e7` |
