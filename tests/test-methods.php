<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\TicketStatus;

$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");

$ticket = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante du 2e étage n'imprime plus.",
    "normale",
    TicketStatus::OPEN,
    $client
);

echo "=== Avant les modifications ===" . PHP_EOL;
$ticket->display();

$ticket->changeTitle("Imprimante hors service");
$ticket->changePriority("haute");
$ticket->close();

echo "=== Après les modifications ===" . PHP_EOL;
$ticket->display();
