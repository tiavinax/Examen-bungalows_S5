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

`Base` ouvre SQLite et initialise les tables/données ; `Dates` lit et manipule les dates ; `Validateur` vérifie les dates, occupants et durée (R1, R3, R4) ; `Disponibilite` cherche les chevauchements avec réservations confirmées et fermetures (R2) ; `Tarification` calcule les coefficients saison/week-end, le prix par nuit et le séjour minimal (R5–R7) ; `Remises` calcule les remises, la taxe et l'acompte (R8–R12). Les classes du niveau 3 seront ajoutées quand elles seront créées.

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

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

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

## Bogue le plus instructif

À compléter après un bogue réellement rencontré : symptôme observé, cause, correctif appliqué et cas ayant confirmé le correctif. Ne pas présenter un exemple hypothétique comme un bogue vécu.
