<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\ReglesGestion;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficherPage(?string $message = null, string $type = 'succes', array $saisie = [], ?string $dateJour = null): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour ?? '2026-03-02',
    ]);
}

Flight::route('GET /', function (): void {
    afficherPage();
});

Flight::route('POST /reserver', function (): void {
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = trim((string) ($donnees['menu'] ?? ''));
    $texteCouverts = trim((string) ($donnees['couverts'] ?? ''));
    $dateDebut = trim((string) ($donnees['date_debut'] ?? ''));
    $dateFin = trim((string) ($donnees['date_fin'] ?? ''));
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));
    $saisie = [
        'client' => $donnees['client'] ?? '',
        'menu' => $menu,
        'couverts' => $texteCouverts,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
    ];

    $pdo = Database::connexion();

    // R1 : nom, couverts entiers et menu existant.
    $stmtMenu = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmtMenu->execute([':code' => $menu]);
    $prixCouvert = $stmtMenu->fetchColumn();

    if ($client === '' || mb_strlen($client, 'UTF-8') > 40
        || !preg_match('/^[0-9]+$/', $texteCouverts)
        || (int) $texteCouverts < 1 || (int) $texteCouverts > 50
        || $prixCouvert === false) {
        afficherPage('R1 : nom, couverts ou menu incorrect.', 'erreur', $saisie, $dateJour ?: '2026-03-02');
        return;
    }
    $couverts = (int) $texteCouverts;

    // R2 : format réel des dates, ordre et durée maximale de cinq jours.
    $debut = ReglesGestion::dateValide($dateDebut);
    $fin = ReglesGestion::dateValide($dateFin);
    if ($debut === null || $fin === null || $dateFin < $dateDebut) {
        afficherPage('R2 : dates invalides ou date de fin avant la date de début.', 'erreur', $saisie, $dateJour ?: '2026-03-02');
        return;
    }
    $nombreJours = (int) $debut->diff($fin)->format('%a') + 1;
    if ($nombreJours > 5) {
        afficherPage('R2 : la réservation ne peut pas dépasser 5 jours.', 'erreur', $saisie, $dateJour ?: '2026-03-02');
        return;
    }
        // R3 : la date du jour est fournie par le formulaire, jamais par l'horloge.
    $jourReference = ReglesGestion::dateValide($dateJour);
    if ($jourReference === null) {
        afficherPage('R3 : date du jour invalide.', 'erreur', $saisie, $dateJour ?: '2026-03-02');
        return;
    }
    $ecart = (int) $jourReference->diff($debut)->format('%r%a');
    if ($ecart < 2) {
        afficherPage('R3 : le premier jour doit être au moins 2 jours après la date du jour.', 'erreur', $saisie, $dateJour);
        return;
    }

    // R4 : chaque jour doit respecter la capacité de 120 couverts.
    $jour = $debut;
    while ($jour <= $fin) {
        $date = $jour->format('Y-m-d');
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        
        $stmt->execute([':jour' => $date]);
        $dejaReserves = (int) $stmt->fetchColumn();

        if ($dejaReserves + $couverts > 120) {
            afficherPage('R4 : capacité dépassée pour le ' . $date . '.', 'erreur', $saisie, $dateJour);
            return;
        }
        $jour = $jour->modify('+1 day');
    }

     // R5, R6 et R7 : calcul en Ariary entiers.
    $montant = ReglesGestion::calculerMontant(
        $couverts,
        $nombreJours,
        (int) $prixCouvert,
        $ecart
    );

    $insert = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
    );
    $insert->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':montant' => $montant,
        ':date_reservation' => $dateJour,
    ]);

    afficherPage('Réservation confirmée. Montant à payer : ' . number_format($montant, 0, '', ' ') . ' Ar.', 'succes', [], $dateJour);
});


//     $insert = $pdo->prepare(
//         "INSERT INTO reservations
//             (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
//          VALUES
//             (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_reservation)"
//     );
//     $insert->execute([
//         ':client' => $client,
//         ':menu' => $menu,
//         ':couverts' => $couverts,
//         ':date_debut' => $dateDebut,
//         ':date_fin' => $dateFin,
//         ':date_reservation' => $dateJour ?: '2026-03-02',
//     ]);

//     afficherPage('Réservation confirmée.', 'succes', [], $dateJour ?: '2026-03-02');
// });



// R8 : annulation avec remboursement selon le nombre de jours restants.
Flight::route('POST /annuler/@id', function (string $id): void {
    $donnees = Flight::request()->data->getData();
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));
    $jourReference = ReglesGestion::dateValide($dateJour);

    if (!ctype_digit($id) || $jourReference === null) {
        afficherPage('R8 : numéro ou date du jour invalide.', 'erreur', [], $dateJour ?: '2026-03-02');
        return;
    }

    $pdo = Database::connexion();
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => (int) $id]);
    $reservation = $stmt->fetch();

    if ($reservation === false || $reservation['statut'] === 'annulee') {
        afficherPage('R8 : réservation inconnue ou déjà annulée.', 'erreur', [], $dateJour);
        return;
    }

    $debut = ReglesGestion::dateValide($reservation['date_debut']);
    $ecart = (int) $jourReference->diff($debut)->format('%r%a');

    if ($ecart < 0) {
        afficherPage('R8 : annulation refusée, la réservation a déjà commencé.', 'erreur', [], $dateJour);
        return;
    }

    if ($ecart >= 7) {
        $pourcentage = 100;
    } elseif ($ecart >= 3) {
        $pourcentage = 50;
    } else {
        $pourcentage = 0;
    }

    $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

    $update = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee',
             date_annulation = :date_annulation,
             remboursement = :remboursement
         WHERE id = :id"
    );
    $update->execute([
        ':date_annulation' => $dateJour,
        ':remboursement' => $remboursement,
        ':id' => (int) $id,
    ]);

    afficherPage(
        'Annulation enregistrée. Remboursement : ' . number_format($remboursement, 0, '', ' ')
            . ' Ar (' . $pourcentage . ' %).',
        'succes',
        [],
        $dateJour
    );
});

Flight::start();
