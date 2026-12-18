<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Validation
{
    public static function r1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        $client = trim($client);
        $longueur = mb_strlen($client);
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit avoir entre 1 et 40 caractères.';
        }

        if (!preg_match('/^[0-9]+$/', $couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    public static function r2(string $dateDebut, string $dateFin): ?string
    {
        if (Dates::lire($dateDebut) === null || Dates::lire($dateFin) === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister vraiment.';
        }

        $ecart = Dates::ecart($dateDebut, $dateFin);
        if ($ecart < 0) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        if ($ecart + 1 > 5) {
            return 'R2 : une réservation dure 5 jours au plus.';
        }

        return null;
    }
}
