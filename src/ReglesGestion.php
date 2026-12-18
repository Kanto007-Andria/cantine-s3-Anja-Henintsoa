<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

class ReglesGestion
{
    public static function dateValide(string $date): ?DateTimeImmutable
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return null;
        }
        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $erreurs = DateTimeImmutable::getLastErrors();
        if ($dt === false || ($erreurs !== false && ($erreurs['warning_count'] > 0 || $erreurs['error_count'] > 0))) {
            return null;
        }
        return $dt;
    }

    public static function calculerMontant(int $couverts, int $nombreJours, int $prixCouvert, int $ecart): int
    {
        $repas = $couverts * $nombreJours;

        // R5 : prix de base + majoration express de 10 % si écart de 2 à 4 jours
        $montant = $repas * $prixCouvert;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        // R6 : remise grand groupe de 10 % si repas >= 100
        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        // R7 : arrondi à la centaine d'Ariary supérieure
        $reste = $montant % 100;
        if ($reste !== 0) {
            $montant += (100 - $reste);
        }

        return $montant;
    }
}
