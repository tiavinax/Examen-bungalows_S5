# Notes du binôme

**Binôme :** Anjaranomena TIAVINA (A) et Celina LOVASOA (B)
**Groupe / classe :** P18A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation R1, R3, R4 (`Validateur`) — ETU3955 | Disponibilité R2 (`Disponibilite`) et route `POST /devis` — ETU4372 |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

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

Cinq lignes : le symptôme, la cause, la correction.
