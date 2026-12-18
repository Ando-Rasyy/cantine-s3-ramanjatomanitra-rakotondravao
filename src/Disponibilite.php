<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;


final class Disponibilite
{
    public const MAX_PAR_JOUR = 120;

   
    public static function r3(string $dateJour, string $dateDebut): ?string
    {
        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);

        if ((int) $jour->diff($debut)->format('%r%a') < 2) {
            return 'R3 : la réservation doit commencer au moins 2 jours après la date du jour.';
        }

        return null;
    }


    public static function dejaReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee'
             AND date_debut <= :jour
             AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

   
    public static function r4(PDO $pdo, int $couverts, string $dateDebut, string $dateFin): ?string
    {
        $jour = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        while ($jour <= $fin) {
            $texte = $jour->format('Y-m-d');
            $deja = self::dejaReserves($pdo, $texte);

            if ($deja + $couverts > self::MAX_PAR_JOUR) {
                return "R4 : plus assez de places le $texte ($deja déjà réservés, maximum "
                    . self::MAX_PAR_JOUR . ' par jour).';
            }

            $jour->modify('+1 day');
        }

        return null;
    }
}
