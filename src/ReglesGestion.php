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
}
