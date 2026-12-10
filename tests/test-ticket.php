<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\TicketStatus;

$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le PC du bureau 12 reste sur un écran noir.",
    "haute",
    TicketStatus::OPEN,
    $client
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "Outlook affiche une erreur de mot de passe.",
    "normale",
    TicketStatus::IN_PROGRESS,
    $client
);

echo "Ticket " . $ticket1->getId() . " : " . $ticket1->getTitle() . PHP_EOL;
echo "Ticket " . $ticket2->getId() . " : " . $ticket2->getTitle() . PHP_EOL;

echo PHP_EOL . "On modifie la priorité du ticket 1" . PHP_EOL;
$ticket1->changePriority("critique");

echo "Priorité du ticket 1 : " . $ticket1->getPriority() . PHP_EOL;
echo "Priorité du ticket 2 : " . $ticket2->getPriority() . PHP_EOL;
