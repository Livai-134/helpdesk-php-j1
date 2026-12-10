<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../tests/outils.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\TicketStatus;

echo "===== Test de l'enum TicketStatus =====" . PHP_EOL;

$livai = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");

// 1. Creer un ticket avec le statut ouvert
$ticket = new Ticket(1, "Souris sans fil", "La souris ne répond plus.", "basse", TicketStatus::OPEN, $livai);
verifier($ticket->getStatus() === TicketStatus::OPEN, "Le ticket est ouvert");

// 2. Le passer en cours
$ticket->startProgress();
verifier($ticket->getStatus() === TicketStatus::IN_PROGRESS, "Le ticket est en cours");

// 3. Le fermer
$ticket->close();
verifier($ticket->getStatus() === TicketStatus::CLOSED, "Le ticket est fermé");

// 4. Valeur de chaque statut
verifier(TicketStatus::OPEN->value === 'ouvert', "OPEN vaut 'ouvert'");
verifier(TicketStatus::IN_PROGRESS->value === 'en_cours', "IN_PROGRESS vaut 'en_cours'");
verifier(TicketStatus::CLOSED->value === 'ferme', "CLOSED vaut 'ferme'");

// 5. Un statut qui n'existe pas ne peut pas etre utilise
verifier(TicketStatus::tryFrom('open') === null, "tryFrom('open') retourne null");

try {
    TicketStatus::from('Ouvert');
    verifier(false, "'Ouvert' ne doit pas être accepté");
} catch (ValueError $e) {
    verifier(true, "from('Ouvert') déclenche une erreur : statut inconnu");
}

// Une chaine a la place de l'enum est refusee par le constructeur
try {
    new Ticket(2, "Test", "Test", "basse", "ouvert", $livai);
    verifier(false, "Une chaîne ne doit pas être acceptée comme statut");
} catch (TypeError $e) {
    verifier(true, "Le constructeur refuse la chaîne \"ouvert\" (il faut TicketStatus)");
}
