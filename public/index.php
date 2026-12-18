<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\Validateur;
use Bungalows\Tarification;
use Bungalows\Remises;
use Bungalows\Dates;
use Bungalows\Annulation;
use Bungalows\ReservationSecurisee;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::route('POST /devis', function (): void {
    $db = Base::ouvrir();
    $saisie = demande();
    $jour = jourDuFormulaire();
    $stmt = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $saisie['id_bungalow']]);
    $bungalow = $stmt->fetch();
    if (!$bungalow) {
        page(['saisie' => $saisie, 'resultat' => ['erreurs' => ['Bungalow inexistant.']]]);
        return;
    }
    $saisie['capacite'] = (int) $bungalow['capacite'];
    $erreurs = Validateur::valider($saisie, $jour);
    if ($erreurs === []) {
        if (!(new Disponibilite($db))->estLibre($saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])) {
            $erreurs[] = 'Le bungalow est déjà occupé sur cette période.';
        }
    }
    if ($erreurs !== []) {
        page(['saisie' => $saisie, 'resultat' => ['erreurs' => $erreurs]]);
        return;
    }
    $nuits = Dates::nuits($saisie['arrivee'], $saisie['depart']);
    $minimum = Tarification::verifierMinimum($saisie['arrivee'], $saisie['depart']);
    if ($minimum !== []) {
        page(['saisie' => $saisie, 'resultat' => ['erreurs' => $minimum]]);
        return;
    }
    $detail = Tarification::decompte((int) $bungalow['prix_base'], $saisie['arrivee'], $saisie['depart']);
    $prix = Remises::calculer($db, $saisie, $detail, $jour);
    page(['saisie' => $saisie, 'resultat' => [
        'erreurs' => [], 'detail' => $detail['detail'], 'reservable' => true,
        'lignes' => [
            ['Nombre de nuits', count($nuits)], ['Sous-total', $detail['sous_total']],
            ['Remise ' . $prix['remise_type'] . ' (' . $prix['remise_pourcentage'] . '%)', -$prix['remise']],
            ['Net', $prix['net']], ['Taxe de séjour (sur place)', $prix['taxe']],
            ['Total', $prix['total']], ['Acompte', $prix['acompte']],
        ],
    ]]);
});

Flight::route('POST /reserver', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $service = new ReservationSecurisee(Base::ouvrir());
    $resultat = $service->reserver($saisie, $jour);

    if (isset($resultat['erreurs'])) {
        page([
            'saisie' => $saisie,
            'resultat' => ['erreurs' => $resultat['erreurs']],
        ]);
        return;
    }

    page([
        'saisie' => $saisie,
        'message' => [
            'type' => 'ok',
            'texte' => 'Réservation confirmée (n° ' . $resultat['id']
                . '). Acompte versé : '
                . number_format($resultat['devis']['acompte'], 0, ',', ' ') . ' Ar.',
        ],
    ]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $jour = jourDuFormulaire();
    $service = new Annulation(Base::ouvrir());
    $resultat = $service->annuler((int) $id, $jour);

    if (isset($resultat['erreur'])) {
        page(['message' => ['type' => 'erreur', 'texte' => $resultat['erreur']]]);
        return;
    }
    page(['message' => ['type' => 'ok', 'texte' => 'Annulation enregistrée. Pénalité : '
        . number_format($resultat['penalite'], 0, ',', ' ') . ' Ar ; remboursement : '
        . number_format($resultat['remboursement'], 0, ',', ' ') . ' Ar ; reste dû : '
        . number_format($resultat['reste_du'], 0, ',', ' ') . ' Ar.']]);
});

Flight::route('POST /prochaine-arrivee', function (): void {
    $d = Flight::request()->data;
    $idBungalow = (int) $d->id_bungalow;
    $nuits = (int) $d->nuits;
    $debut = (string) $d->debut;
    if ($nuits < 1 || Dates::lire($debut) === null) {
        page(['message' => ['type' => 'erreur', 'texte' => 'Indiquez un nombre de nuits d\'au moins 1 et une date de début valide.']]);
        return;
    }
    $arrivee = (new Disponibilite(Base::ouvrir()))->prochaineArrivee($idBungalow, $nuits, $debut);
    page(['message' => $arrivee === null
        ? ['type' => 'erreur', 'texte' => 'Aucune arrivée libre pour ' . $nuits . ' nuit(s) dans l\'année qui suit le ' . $debut . '.']
        : ['type' => 'ok', 'texte' => 'Première arrivée libre pour ' . $nuits . ' nuit(s) : ' . $arrivee . '.']]);
});

Flight::start();
