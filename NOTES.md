# Notes du binôme

**Binôme :** Anjaranomena TIAVINA (A) et Celina LOVASOA (B)
**Groupe / classe :** P18A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation R1, R3, R4 (`Validateur`) — ETU3955 | Disponibilité R2 (`Disponibilite`) et route `POST /devis` — ETU4372 |
| 2 | Saisons, prix de nuit, séjour minimal R5–R7 (`Tarification`) — ETU3955 | Remises, taxe et acompte R8–R12 (`Remises`) — ETU4372 ; A intègre l'affichage du devis |
| 3 | Annulation R13–R14 et route `POST /annuler/@id` — ETU3955 | Réservation sûre R15 et route `POST /reserver`, script `concurrence.php` — ETU4372 |

## Architecture choisie

`Base` ouvre SQLite et initialise les tables/données ; `Dates` lit et manipule les dates ; `Validateur` vérifie les dates, occupants et durée (R1, R3, R4) ; `Disponibilite` cherche les chevauchements avec réservations confirmées et fermetures (R2) ; `Tarification` calcule les coefficients saison/week-end, le prix par nuit et le séjour minimal (R5–R7) ; `Remises` calcule les remises, la taxe et l'acompte (R8–R12) ; `ReservationSecurisee` valide, recalcule le devis et enregistre la réservation dans une transaction ; `Annulation` calcule la pénalité et met à jour le statut sans supprimer la ligne.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible telle que `2027-02-30` | Refuser la demande ; seul le refus de date s'affiche | Envoyer une requête `curl` à `POST /devis` avec cette date |
| 2 | R1 | Arrivée aujourd'hui ou la veille | Accepter aujourd'hui ; refuser une arrivée passée | Avec jour simulé `2026-12-18`, essayer `2026-12-18` puis `2026-12-17` |
| 3 | R1, R4 | Départ égal à l'arrivée ; durée de 30 ou 31 nuits | Refuser départ égal ; accepter 30 nuits et refuser 31 | Comparer les demandes correspondantes sur `POST /devis` |
| 4 | R3 | Vanille, 2 adultes + 5 enfants | Arrondir les places enfants vers le haut : 3 ; refuser car total 5 dépasse capacité 4 | Comparer Vanille 2 adultes + 4 enfants (accepté) et +5 (refusé) |
| 5 | R3, R4 | Zéro adulte avec capacité dépassée | Afficher ensemble les refus adulte et capacité lorsque les dates sont valides | Envoyer une demande datée valide avec 0 adulte et assez d'enfants |
| 6 | R2 | Arrivée le jour du départ d'une réservation | Accepter : périodes `[arrivée, départ)` non chevauchantes | Ylang 16–18 janvier après le départ existant le 16 janvier |
| 7 | R2 | Une nuit commune à deux séjours | Refuser car il existe un chevauchement | Ylang 13–15 janvier, face à la réservation du 10–14 janvier |
| 8 | R2 | Séjour qui touche une fermeture à une borne | Nuits fermées bloquées ; départ au début et arrivée à la fin acceptés | Vanille 2–4 mars refusé ; 27 fév–1er mars et 8–10 mars acceptés |
| 9 | R13, R14 | Annulation à la limite d'un palier, notamment 13 jours avant une arrivée haute saison | Hors haute saison : 13 jours = 30 % ; haute saison : 13 jours = 70 %, car les seuils sont doublés | Refaire les scénarios avec date d'annulation simulée : 14/13, 7/6, 2/1 jours hors saison et 28/27, 14/13, 4/3 jours en haute saison |
| 10 | R13 | Acompte inférieur à la pénalité, puis supérieur | Remboursement et reste dû ne deviennent jamais négatifs ; calculer respectivement `max(0, versé − pénalité)` et `max(0, pénalité − versé)` | Vérifier les cas Rakoto et haute saison du tableau du TP |
| 11 | R15 | Deux réservations concurrentes du même bungalow et de la même période | La transaction prend le verrou d'écriture avant le contrôle ; une seule réservation peut être confirmée | Exécuter `php concurrence.php` et vérifier le refus de la seconde réservation protégée |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | — |
| 28 jours ou plus | — | 0 % |
| 7 à 13 jours | 30 % | — |
| 14 à 27 jours | — | 30 % |
| 2 à 6 jours | 70 % | — |
| 4 à 13 jours | — | 70 % |
| 0 ou 1 jour, ou arrivée dépassée | 100 % | — |
| 0 à 3 jours, ou arrivée dépassée | — | 100 % |

## Tableau des périodes (niveau 1)

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non |
| 10 → 14 janvier | 13 → 15 janvier | Oui |
| 10 → 20 janvier | 12 → 13 janvier | Oui |
| 10 → 12 janvier | 10 → 12 janvier | Oui |

## Réponses aux questions

1. Les périodes `[arrivée, départ)` se chevauchent si `arrivée1 < départ2 && arrivée2 < départ1`. Les comparaisons sont strictes, donc départ le jour de l'arrivée suivante = pas de conflit.
2. Dans un hôtel, le client A libère sa chambre le matin du jour J ; après son départ et le ménage, le client B peut arriver le même jour. Le jour de départ n'est pas une nuit occupée par A.
3. En C, la fidélité pourrait être applicable, mais elle ne se cumule pas avec la remise de longue durée : on retient seulement la plus forte (10 %). En E, une nuit est en haute saison, donc R9 rend la remise de fidélité non applicable ; R10 n'a pas à départager cette remise avec une autre.
4. La taxe ne porte que sur les sept premières nuits : `2 000 Ar × 2 adultes × 7 nuits = 28 000 Ar`.
5. Le 14 juillet est hors haute saison : 13 jours avant l'arrivée tombe dans le palier 7–13 jours, soit 30 %. Pour une arrivée le 15 juillet, haute saison, les seuils sont doublés ; 13 jours tombe dans le palier 4–13 jours, soit 70 %.
6. Un `DELETE` ferait perdre l'historique de la réservation (client, bungalow, dates, net et acompte) ainsi que les informations de son annulation (date, pénalité et remboursement). Le statut `ANNULEE` conserve ces données tout en libérant le bungalow.
7. Sans verrou, les deux clients peuvent chacun vérifier « libre » avant que l'un ou l'autre insère, puis tous deux insérer. `BEGIN IMMEDIATE` prend le verrou d'écriture avant le contrôle : la seconde transaction attend ou échoue ; après la première, elle relit la disponibilité et refuse le séjour.

Question bonus : le déclencheur ne rend pas `BEGIN IMMEDIATE` inutile. Le déclencheur protège la base contre une insertion qui contourne l'application ; la transaction sérialise le contrôle de disponibilité et l'enregistrement faits par l'application. Ils fournissent deux protections complémentaires.

## Bogue le plus instructif

Le bouton d'annulation envoyait l'identifiant de route comme chaîne alors que le callback exigeait un `int` sous `strict_types=1`, ce qui pouvait provoquer une erreur HTTP 500 avant l'appel au service. Le callback accepte maintenant une chaîne et la convertit en entier avant d'appeler `Annulation::annuler()`. À confirmer en cliquant sur Annuler et en vérifiant le résultat dans l'application.

## Bonus

**Bonus A : prochaine arrivée libre.** `Disponibilite::prochaineArrivee($idBungalow, $nuits, $debut)` teste, jour après jour sur 365 jours, `estLibre()` pour la durée demandée et renvoie la première arrivée libre, ou `null`. Elle est affichée par le formulaire « Prochaine arrivée libre » de la page (`POST /prochaine-arrivee`). Essais : Ylang, 3 nuits à partir du 10 janvier 2027 → 16 janvier ; Vanille, 3 nuits à partir du 27 février 2027 → 8 mars (la fermeture bloque jusqu'au 8) ; 0 nuit → refus.

**Bonus B : déclencheur.** `bonus-declencheur.sql` crée `refuse_chevauchement` (`BEFORE INSERT`, uniquement pour les réservations `CONFIRMEE`, mêmes bornes semi-ouvertes que R2). Essais par `INSERT` direct : Ylang 16 → 18 janvier 2027 accepté ; Ylang 15 → 17 janvier 2027 refusé avec `CHEVAUCHEMENT` ; le même séjour avec le statut `ANNULEE` est accepté (une annulée ne bloque pas).

**Question bonus : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ?** Non, pas pour l'application. Pour éviter le chevauchement lui-même, le déclencheur suffit presque : un `INSERT` est atomique et SQLite n'autorise qu'un seul écrivain à la fois, donc deux insertions concurrentes ne passent pas toutes les deux. Mais `BEGIN IMMEDIATE` reste utile : (1) il protège toute la séquence lecture-contrôles-calcul-insertion, donc le devis (remises de fidélité, acompte) est calculé sur un état de la base qui ne change pas avant l'enregistrement ; (2) il prend le verrou d'écriture dès le début et évite qu'une lecture promue en écriture échoue en `SQLITE_BUSY` au milieu ; (3) il permet de renvoyer les messages de refus de R1 à R7 de façon claire, alors que le déclencheur ne renvoie que `CHEVAUCHEMENT`. Le déclencheur est donc un filet de sécurité pour les `INSERT` écrits à la main ou par un autre programme, pas un remplaçant. Limites : il ne contrôle ni les fermetures ni un `UPDATE` qui remettrait une réservation annulée en `CONFIRMEE`.
