<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Validation;
use App\Disponibilite;
use App\Dates;
use App\Tarif;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Enregistre une réservation après les contrôles R1 et R2.
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $texte = static fn ($valeur): string => is_scalar($valeur) ? (string) $valeur : '';
    $client = $texte($donnees['client'] ?? '');
    $menu = $texte($donnees['menu'] ?? '');
    $couverts = $texte($donnees['couverts'] ?? '');
    $dateDebut = $texte($donnees['date_debut'] ?? '');
    $dateFin = $texte($donnees['date_fin'] ?? '');
    $dateJour = $texte($donnees['date_jour'] ?? '');
    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
    ];

    $erreur = Validation::r1($pdo, $client, $couverts, $menu);
    if ($erreur === null) {
        $erreur = Validation::r2($dateDebut, $dateFin);
    }
     if ($erreur === null && Dates::lire($dateJour) === null) {
        $erreur = 'R2 : la date du jour doit être au format AAAA-MM-JJ et exister vraiment.';
    }
    if ($erreur === null) {
        $erreur = Disponibilite::r3($dateJour, $dateDebut);
    }
    if ($erreur === null) {
        $erreur = Disponibilite::r4($pdo, (int) $couverts, $dateDebut, $dateFin);
    }
    if ($erreur !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => $saisie,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :date_debut, :date_fin, 0, :statut, :date_reservation)'
    );
    $stmt->execute([
        ':client' => trim($client),
        ':menu' => $menu,
        ':couverts' => (int) $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':statut' => 'confirmee',
        ':date_reservation' => $dateJour,
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation enregistrée (n° ' . $pdo->lastInsertId() . ').',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();
