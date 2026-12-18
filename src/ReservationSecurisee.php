<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;
use Throwable;

final class ReservationSecurisee
{
    public function __construct(private PDO $db) {}

    public function reserver(array $demande, string $jour): array
    {
        try {
            $this->db->exec('BEGIN IMMEDIATE');
            $stmt = $this->db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id=:id');
            $stmt->execute([':id'=>$demande['id_bungalow']]);
            $b = $stmt->fetch();
            if (!$b) {
                $this->db->exec('ROLLBACK');
                return ['erreurs'=>['Bungalow inexistant.']];
            }
            $demande['capacite'] = (int) $b['capacite'];
            $erreurs = Validateur::valider($demande, $jour);
            if ($erreurs !== []) {
                $this->db->exec('ROLLBACK');
                return ['erreurs'=>$erreurs];
            }
            if (!(new Disponibilite($this->db))->estLibre((int)$demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
                $this->db->exec('ROLLBACK');
                return ['erreurs'=>['Le bungalow est déjà occupé sur cette période.']];
            }
            $erreurs = Tarification::verifierMinimum($demande['arrivee'], $demande['depart']);
            if ($erreurs !== []) {
                $this->db->exec('ROLLBACK');
                return ['erreurs'=>$erreurs];
            }
            $decompte = Tarification::decompte((int)$b['prix_base'], $demande['arrivee'], $demande['depart']);
            $devis = Remises::calculer($this->db, $demande, $decompte, $jour);
            $insert = $this->db->prepare("INSERT INTO reservation (id_bungalow,nom_client,email,arrivee,depart,adultes,enfants,statut,net,taxe,verse,cree_le) VALUES (:bungalow,:nom,:email,:arrivee,:depart,:adultes,:enfants,'CONFIRMEE',:net,:taxe,:verse,:jour)");
            $insert->execute([
                ':bungalow'=>$demande['id_bungalow'], ':nom'=>$demande['nom_client'], ':email'=>$demande['email'],
                ':arrivee'=>$demande['arrivee'], ':depart'=>$demande['depart'], ':adultes'=>$demande['adultes'],
                ':enfants'=>$demande['enfants'], ':net'=>$devis['net'], ':taxe'=>$devis['taxe'],
                ':verse'=>$devis['acompte'], ':jour'=>$jour,
            ]);
            $id = (int)$this->db->lastInsertId();
            $this->db->exec('COMMIT');
            return ['id'=>$id, 'devis'=>$devis];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->exec('ROLLBACK');
            return ['erreurs'=>['Réservation impossible : ' . $e->getMessage()]];
        }
    }
}