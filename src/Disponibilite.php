<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public function __construct(private PDO $db)
    {
    }

    public function estLibre(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): bool {
        $sql = <<<'SQL'
            SELECT
                (SELECT COUNT(*)
                 FROM reservation r
                 WHERE r.id_bungalow = :id_reservation
                   AND r.statut = 'CONFIRMEE'
                   AND r.arrivee < :depart_reservation
                   AND r.depart > :arrivee_reservation
                   AND (:ignorer IS NULL OR r.id <> :ignorer_filtre)
                )
                +
                (SELECT COUNT(*)
                 FROM fermeture f
                 WHERE f.id_bungalow = :id_fermeture
                   AND f.debut < :depart_fermeture
                   AND f.fin > :arrivee_fermeture
                ) AS conflits
            SQL;

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_reservation' => $idBungalow,
            ':depart_reservation' => $depart,
            ':arrivee_reservation' => $arrivee,
            ':ignorer' => $ignorerReservation,
            ':ignorer_filtre' => $ignorerReservation,
            ':id_fermeture' => $idBungalow,
            ':depart_fermeture' => $depart,
            ':arrivee_fermeture' => $arrivee,
        ]);

        return (int) $stmt->fetchColumn() === 0;
    }

    /**
     * Bonus A : première date d'arrivée, à partir de $debut, où $nuits nuits consécutives sont libres.
     * Cherche sur un an (365 jours d'arrivée possibles) ; retourne null si rien n'est libre.
     */
    public function prochaineArrivee(int $idBungalow, int $nuits, string $debut): ?string
    {
        if ($nuits < 1 || Dates::lire($debut) === null) {
            return null;
        }
        for ($i = 0; $i < 365; $i++) {
            $arrivee = Dates::ajouter($debut, $i);
            if ($this->estLibre($idBungalow, $arrivee, Dates::ajouter($arrivee, $nuits))) {
                return $arrivee;
            }
        }
        return null;
    }
}
