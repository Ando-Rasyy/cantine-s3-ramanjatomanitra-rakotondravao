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

    $stmtMenu = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmtMenu->execute([':code' => $menu]);
    $prixCouvert = (int) $stmtMenu->fetchColumn();
    $jours = Dates::ecart($dateDebut, $dateFin) + 1;
    $ecart = Dates::ecart($dateJour, $dateDebut);
    $montant = Tarif::calculer($prixCouvert, (int) $couverts, $jours, $ecart);

    $stmt = $pdo->prepare(
        'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :date_debut, :date_fin, :montant, :statut, :date_reservation)'
    );
    $stmt->execute([
        ':client' => trim($client),
        ':menu' => $menu,
        ':couverts' => (int) $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':montant' => $montant,
        ':statut' => 'confirmee',
        ':date_reservation' => $dateJour,
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation enregistrée (n° ' . $pdo->lastInsertId() . ') — montant ' .
            number_format($montant, 0, '', ' ') . ' Ar.',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::route('POST /annuler/@id', function ($id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $texte = static fn ($valeur): string => is_scalar($valeur) ? (string) $valeur : '';
    $dateJour = $texte($donnees['date_jour'] ?? '');

    $reservation = null;
    $erreur = null;

    if (Dates::lire($dateJour) === null) {
        $erreur = 'R8 : la date du jour doit être au format AAAA-MM-JJ et exister vraiment.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => (int) $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            $erreur = 'R8 : aucune réservation ne porte ce numéro.';
        } elseif ($reservation['statut'] === 'annulee') {
            $erreur = 'R8 : cette réservation est déjà annulée.';
        } else {
            $ecart = Dates::ecart($dateJour, $reservation['date_debut']);
            if ($ecart < 0) {
                $erreur = 'R8 : la réservation a déjà commencé.';
            }
        }
    }

    if ($erreur !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => [],
            'dateJour' => $dateJour,
        ]);
        return;
    }

    $ecart = Dates::ecart($dateJour, $reservation['date_debut']);
    $pourcentage = $ecart >= 7 ? 100 : ($ecart >= 3 ? 50 : 0);
    $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

    $stmt = $pdo->prepare(
        'UPDATE reservations
         SET statut = :statut, date_annulation = :date_annulation, remboursement = :remboursement
         WHERE id = :id'
    );
    $stmt->execute([
        ':statut' => 'annulee',
        ':date_annulation' => $dateJour,
        ':remboursement' => $remboursement,
        ':id' => (int) $id,
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Annulation acceptée (n° ' . (int) $id . ') — remboursement ' .
            number_format($remboursement, 0, '', ' ') . ' Ar (' . $pourcentage . ' %).',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();
