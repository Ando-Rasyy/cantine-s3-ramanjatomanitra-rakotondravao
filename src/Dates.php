<?php

declare(strict_types=1);

namespace App;

use DateTime;

final class Dates
{
    public static function lire(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }

    public static function ecart(string $debut, string $fin): int
    {
        $dateDebut = new DateTime($debut);
        $dateFin = new DateTime($fin);

        return (int) $dateDebut->diff($dateFin)->format('%r%a');
    }
}
