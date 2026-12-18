# Journal de bord individuel

**Nom et prénom :** LOVASOA Celina
**Numéro étudiant :** ETU4372
**Binôme avec :** TIAVINA Anjaranomena (ETU3955)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 10h50| 1 | Préparation des journaux ETU4372 | `19c07b2` | Aucun (pas de code) | Premier commit `9d855db` sur la bonne branche après une erreur de branche |
| 2 | 18/12 11h| 1 | Notes du niveau 1 (tableau des périodes, réponses 1 et 2) et journal IA | `2d55a81` | Aucun (pas de code) | |
| 3 | 18/12 11h15| 1 | Contrôle de disponibilité R2 (`Disponibilite::estLibre`) | `e016329` | Ylang 14–16 refus, 13–15 refus, 16–18 libre ; Vanille 2–4 mars refus, 27 fév–1er mars libre, 8–10 mars libre ; réservation ignorée : OK | Une seule requête SQL avec paramètres liés |
| 4 | 18/12 11h45| 1 | Route `POST /devis` (validation puis disponibilité) | `8468d97` | 15 cas du jeu d'essai du TP (capacité, adulte, dates, 30 nuits, passé, occupations, fermeture) conformes ; erreurs cumulées (0 adulte, 9 enfants, 31 nuits) : 3 messages | Date du jour simulée : 2026-12-18 ; essais faits avec `curl` sur une copie du projet |
| 5 | 18/12 14h20| 2 | Remises, taxe et acompte R8–R12 (`Remises::calculer`) | `9de3452` | Cas A, B, C, D, D2, E, F, G, H du TP : sous-total, remise, net, taxe et acompte conformes (essais sur la classe seule, avec `Tarification` d'ETU3955) | Calcul de l'acompte du bloc fourni faux (10 fois trop grand), corrigé ; pas encore testé via la route `POST /devis` (intégration par ETU3955) |
| 6 | 18/12 14:40| 3 | Réservation transactionnelle R15 (`ReservationSecurisee::reserver`) | `6fc2570` | Vanille 8 → 15 février 2027 : réservation créée (net 1 198 800, taxe 28 000, versé 360 000) ; même demande une 2e fois : refus « déjà occupé » ; fermeture : refus ; séjour de Noël de 2 nuits : refus (minimum 5) ; aucune transaction restée ouverte après les refus | Essais sur la classe seule, base en mémoire ; pas encore testé via `POST /reserver` (intégration par ETU3955) |
| 7 | 18/12 14:54| 3 | Démonstration de concurrence (`concurrence.php`) | `d3357c7` | Script exécuté sur une copie du projet : les 6 lignes attendues s'affichent | Démonstration avec un seul processus ; la preuve avec deux processus simultanés reste à faire en séance si demandée |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
