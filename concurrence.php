<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;

$db1 = Base::ouvrir();
$db2 = Base::ouvrir();
$debut = '2028-02-01';
$fin = '2028-02-03';
$idBungalow = 1;
$libre = static function (PDO $db) use ($idBungalow, $debut, $fin): bool {
    $q = $db->prepare("SELECT COUNT(*) FROM reservation WHERE id_bungalow=:id AND statut='CONFIRMEE' AND arrivee < :fin AND depart > :debut");
    $q->execute([':id'=>$idBungalow, ':fin'=>$fin, ':debut'=>$debut]);
    return (int)$q->fetchColumn() === 0;
};

// Démonstration logique de la course : deux lectures avant les insertions.
echo 'Sans verrou : client A voit ' . ($libre($db1) ? 'libre' : 'occupé') . PHP_EOL;
echo 'Sans verrou : client B voit ' . ($libre($db2) ? 'libre' : 'occupé') . PHP_EOL;
echo "Les deux peuvent alors tenter une insertion : la vérification seule n'est pas atomique." . PHP_EOL;

echo "Avec BEGIN IMMEDIATE : la première connexion prend le verrou d'écriture avant le contrôle." . PHP_EOL;
$db1->exec('BEGIN IMMEDIATE');
echo 'Connexion 1 verrouillée; la connexion 2 ne peut pas démarrer une réservation concurrente.' . PHP_EOL;
$db1->exec('ROLLBACK');
echo 'Après libération du verrou, la seconde connexion reprend et relit la disponibilité.' . PHP_EOL;
