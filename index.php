<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\TicketStatus;

echo "Bienvenue dans le projet Helpdesk !" . PHP_EOL . PHP_EOL;

$livai = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");
$hange = new Client(2, "Hange Zoe", "hange.zoe@helpdesk.test");

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le PC du bureau 12 reste sur un écran noir.",
    "haute",
    TicketStatus::OPEN,
    $livai
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "Le Wi-Fi se coupe toutes les 5 minutes en salle de réunion.",
    "normale",
    TicketStatus::OPEN,
    $hange
);

$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "Message d'erreur à l'ouverture de la boîte mail.",
    "critique",
    TicketStatus::OPEN,
    $livai
);

$tickets = [$ticket1, $ticket2, $ticket3];

echo "===== Tickets créés =====" . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
}

echo PHP_EOL . "===== Modifications =====" . PHP_EOL;

$ticket2->changePriority("haute");
echo "Priorité du ticket 2 passée à : " . $ticket2->getPriority() . PHP_EOL;

$ticket1->changeTitle("PC du bureau 12 en panne");
echo "Titre du ticket 1 modifié en : " . $ticket1->getTitle() . PHP_EOL;

$ticket3->close();
echo "Ticket 3 fermé" . PHP_EOL;

try {
    $ticket1->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo "Priorité \"urgente++\" refusée : " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "===== État final =====" . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
}
