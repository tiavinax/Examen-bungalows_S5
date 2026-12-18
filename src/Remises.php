<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;

final class Remises
{
    /** @return array{remise_pourcentage:int,remise_type:string,remise:int,net:int,taxe:int,total:int,acompte:int} */
    public static function calculer(PDO $db, array $demande, array $decompte, string $jour): array
    {
        $nuits = $decompte['nuits'];
        $sousTotal = $decompte['sous_total'];
        $nbNuits = count($nuits);

        $dureePct = $nbNuits >= 14 ? 15 : ($nbNuits >= 7 ? 10 : 0);
        $email = mb_strtolower(trim((string) ($demande['email'] ?? '')));
        $stmt = $db->prepare("SELECT COUNT(*) FROM reservation WHERE statut = 'CONFIRMEE' AND depart <= :jour AND lower(trim(email)) = :email");
        $stmt->execute([':jour' => $jour, ':email' => $email]);
        $sejoursTermines = (int) $stmt->fetchColumn();
        $fidPct = $sejoursTermines >= 5 ? 8 : ($sejoursTermines >= 2 ? 5 : 0);

        $hauteSaison = false;
        foreach ($nuits as $nuit) {
            if (Tarification::coefficientSaison($nuit) === 150) {
                $hauteSaison = true;
                break;
            }
        }
        if ($hauteSaison) {
            $fidPct = 0;
        }

        if ($dureePct >= $fidPct) {
            $remisePct = $dureePct;
            $type = $dureePct > 0 ? 'longue durée' : 'aucune';
        } else {
            $remisePct = $fidPct;
            $type = 'fidélité';
        }
        $remise = intdiv($sousTotal * $remisePct + 50, 100);
        $net = $sousTotal - $remise;
        $adultes = (int) $demande['adultes'];
        $taxe = 2000 * $adultes * min(7, $nbNuits);
        $total = $net + $taxe;
        $delai = Dates::ecartJours($jour, (string) $demande['arrivee']);
        if ($delai < 7) {
            $acompte = $net;
        } else {
            $acompte = min($net, intdiv($net * 30 + 99999, 100000) * 1000);
        }

        return compact('remisePct', 'remise', 'net', 'taxe', 'total', 'acompte') + [
            'remise_pourcentage' => $remisePct,
            'remise_type' => $type,
        ];
    }
}
