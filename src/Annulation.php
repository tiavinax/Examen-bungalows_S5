<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;

final class Annulation
{
    public function __construct(private PDO $db) {}

    /** @return array{penalite:int,remboursement:int,reste_du:int}|array{erreur:string} */
    public function annuler(int $id, string $jour): array
    {
        $stmt = $this->db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch();
        if (!$r) return ['erreur' => 'Réservation inconnue.'];
        if ($r['statut'] !== 'CONFIRMEE') return ['erreur' => 'Réservation déjà annulée.'];
        if (!Dates::lire($jour) || $jour >= $r['depart']) return ['erreur' => 'Annulation impossible après le début du séjour.'];

        $joursAvant = Dates::ecartJours($jour, $r['arrivee']);
        $haute = Tarification::coefficientSaison($r['arrivee']) === 150;
        if ($haute) {
            $pct = $joursAvant >= 28 ? 0 : ($joursAvant >= 14 ? 30 : ($joursAvant >= 4 ? 70 : 100));
        } else {
            $pct = $joursAvant >= 14 ? 0 : ($joursAvant >= 7 ? 30 : ($joursAvant >= 2 ? 70 : 100));
        }
        $penalite = intdiv((int) $r['net'] * $pct + 50, 100);
        $remboursement = max(0, (int) $r['verse'] - $penalite);
        $reste = max(0, $penalite - (int) $r['verse']);
        $update = $this->db->prepare("UPDATE reservation SET statut='ANNULEE', penalite=:penalite, remboursement=:remboursement, annulee_le=:jour WHERE id=:id AND statut='CONFIRMEE'");
        $update->execute([':penalite'=>$penalite, ':remboursement'=>$remboursement, ':jour'=>$jour, ':id'=>$id]);
        if ($update->rowCount() !== 1) return ['erreur' => 'La réservation a déjà été annulée.'];
        return ['penalite'=>$penalite, 'remboursement'=>$remboursement, 'reste_du'=>$reste];
    }
}
