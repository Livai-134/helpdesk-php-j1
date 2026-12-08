<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Service/displayNotification.php';

echo "===== Démonstration du polymorphisme =====" . PHP_EOL . PHP_EOL;

$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");
$hange = new Client(2, "Hange Zoe", "hange.zoe@helpdesk.test");
$technician = new Technician(3, "Erwin Smith", "erwin.smith@helpdesk.test", "Réseau");

$ticket1 = new Ticket(12, "Connexion impossible", "Le poste ne trouve pas le réseau.", "haute", "ouvert", $client);
$ticket2 = new Ticket(13, "Imprimante bloquée", "Bourrage papier au 2e étage.", "basse", "en_cours", $hange);
$comment = new Comment(1, $ticket1, $technician, "Je regarde le switch de l'étage.");
$ticket1->addComment($comment);

echo "--- Appel avec un Ticket ---" . PHP_EOL;
displayNotification($ticket1);

echo PHP_EOL . "--- Appel avec un Comment ---" . PHP_EOL;
displayNotification($comment);

echo PHP_EOL . "--- Parcours d'une collection d'objets notifiables ---" . PHP_EOL;
$items = [$ticket1, $comment, $ticket2];

foreach ($items as $item) {
    displayNotification($item);
}
