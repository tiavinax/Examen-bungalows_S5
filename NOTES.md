# Notes du binôme

**Binôme :** Anjaranomena TIAVINA (A) et Celina LOVASOA (B)  
**Groupe / classe :** P18A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation R1, R3, R4 (`Validateur`) — ETU3955 | Disponibilité R2 (`Disponibilite`) et route `POST /devis` — ETU4372 |
| 2 | Saisons, prix par nuit et séjour minimal R5–R7 (`Tarification`) ; intégration du devis — ETU3955 | Remises, taxe et acompte R8–R12 (`Remises`) — ETU4372 |
| 3 | Annulation R13–R14 (`Annulation`) et route `POST /annuler/@id` — ETU3955 | Réservation sûre R15 (`ReservationSecurisee`), route `POST /reserver` et `concurrence.php` — ETU4372 |

## Architecture choisie

Arborescence des classes et attribution du travail. `Base` et `Dates` sont fournis dans le projet de départ.

```text
src/
├── Annulation.php             — ETU3955 : pénalité et annulation logique (R13–R14)
├── Base.php                   — fourni : connexion et initialisation SQLite
├── Dates.php                  — fourni : lecture et opérations sur les dates
├── Disponibilite.php          — ETU4372 : recherche des conflits (R2)
├── Remises.php                — ETU4372 : remises, taxe et acompte (R8–R12)
├── ReservationSecurisee.php   — ETU4372 : validation, disponibilité et insertion transactionnelle (R15)
├── Tarification.php           — ETU3955 : saisons, prix des nuits et séjour minimum (R5–R7)
└── Validateur.php             — ETU3955 : dates, capacité, adultes et durée (R1, R3, R4)
```

Les routes Flight sont dans `public/index.php` : `POST /devis` présente le résultat du niveau 1 puis le devis du niveau 2 ; `POST /reserver` délègue à `ReservationSecurisee` ; `POST /annuler/@id` délègue à `Annulation`. La vue du formulaire et des résultats est `app/views/accueil.php`.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible, par exemple `2027-02-30` | Refuser la demande et n'afficher que le refus de date | Envoyer `curl` à `POST /devis`, car le champ date du navigateur bloque cette saisie |
| 2 | R1 | Arrivée aujourd'hui ou la veille | Accepter aujourd'hui ; refuser une arrivée passée | Jour simulé `2026-12-18`, essais avec arrivée `2026-12-18` et `2026-12-17` |
| 3 | R1, R4 | Départ égal à l'arrivée ; séjour de 30 ou 31 nuits | Refuser départ égal ; accepter 30 nuits et refuser 31 | Soumettre les trois périodes valides au formulaire et comparer les refus |
| 4 | R3 | Vanille, 2 adultes et 5 enfants | Les enfants occupent `ceil(5/2) = 3` places ; total 5, donc refus (capacité 4) | Comparer 2 adultes + 4 enfants (accepté) à 2 + 5 (refusé) |
| 5 | R3, R4 | Zéro adulte et capacité dépassée, avec dates valides | Afficher ensemble les refus adulte et capacité | Soumettre 0 adulte et assez d'enfants pour dépasser la capacité |
| 6 | R2 | Arrivée le jour du départ d'une réservation existante | Accepter : les périodes sont semi-ouvertes et n'ont pas de nuit commune | Ylang, arrivée le 16 janvier après le départ du 16 janvier |
| 7 | R2 | Une seule nuit commune à deux séjours | Refuser car les séjours se chevauchent | Ylang du 13 au 15 janvier, comparé au séjour existant du 10 au 14 |
| 8 | R2 | Séjour qui touche une fermeture à ses bornes | Les nuits fermées bloquent ; départ au début ou arrivée à la fin de la fermeture sont permis | Vanille 2–4 mars refusé ; 27 fév.–1er mars et 8–10 mars acceptés |
| 9 | R13, R14 | Annulation à 13 jours d'une arrivée hors saison puis haute saison | Hors haute saison : 30 % ; arrivée haute saison : 70 %, car les seuils doublent | Choisir les dates d'annulation dans le calendrier et comparer les résultats aux cas du TP |
| 10 | R13 | Acompte inférieur à la pénalité ou supérieur | Remboursement et reste dû ne peuvent pas être négatifs | Vérifier les calculs `max(0, versé − pénalité)` avec les cas d'annulation du TP |
| 11 | R15 | Deux demandes simultanées pour le même bungalow et la même période | La transaction verrouille avant le contrôle ; la seconde réservation doit être refusée | Exécuter `php concurrence.php` ; noter que la preuve simultanée reste à confirmer si le script ne lance pas deux processus |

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

## Réponses aux questions

1. Les périodes `[arrivée, départ)` se chevauchent si `arrivée1 < départ2 && arrivée2 < départ1`. Les comparaisons sont strictes : un départ le jour d'une nouvelle arrivée ne bloque pas.
2. Dans un hôtel, le premier client libère sa chambre le matin du jour J ; après son départ et le ménage, le client suivant peut arriver le même jour. Le jour du départ n'est pas une nuit du premier séjour.
3. En C, une remise de fidélité serait possible, mais R10 interdit le cumul : on retient la plus forte, ici la remise de longue durée de 10 %. En E, la fidélité est non applicable selon R9 parce qu'au moins une nuit est de haute saison ; il n'y a donc pas deux remises à départager.
4. La taxe est limitée aux sept premières nuits. Avec deux adultes : `2 000 Ar × 2 × 7 = 28 000 Ar`, même si le séjour dure 14 nuits.
5. Le 14 juillet est hors haute saison : 13 jours avant l'arrivée correspond au palier 7–13 jours, soit 30 %. Le 15 juillet est en haute saison et les seuils sont doublés ; 13 jours tombe dans le palier 4–13 jours, soit 70 %.
6. Un `DELETE` ferait perdre l'historique du séjour (client, bungalow, dates, net, acompte) ainsi que les informations de l'annulation (date, pénalité, remboursement). Le statut `ANNULEE` conserve ces données tout en libérant le bungalow.
7. Sans verrou, A vérifie et voit « libre », B vérifie aussi et voit « libre », puis A et B insèrent la même période. `BEGIN IMMEDIATE` prend le verrou d'écriture avant la vérification : B doit attendre ou échouer ; après le commit de A, B relit la disponibilité et ne peut pas insérer le doublon.

**Question bonus.** Non. Le déclencheur protège la base contre une insertion concurrente ou écrite hors de l'application. `BEGIN IMMEDIATE` protège le processus applicatif qui doit grouper le contrôle de disponibilité et l'insertion dans une transaction. Les deux protections sont complémentaires.

## Bogue le plus instructif

Le clic sur **Annuler** a produit une erreur HTTP 500. La route recevait l'identifiant `@id` comme chaîne, mais son callback exigeait un `int` avec `strict_types=1`. Le callback a été corrigé pour recevoir une chaîne et convertir l'identifiant en entier avant l'appel au service d'annulation. La correction doit être confirmée en application en vérifiant le message de résultat et le statut `ANNULEE`.
