<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

echo "===== Démonstration des relations entre objets =====" . PHP_EOL . PHP_EOL;

// 1. Un utilisateur
$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");

// 2. Un technicien
$technician = new Technician(2, "Erwin Smith", "erwin.smith@helpdesk.test", "Matériel informatique");

// 3. Un ticket créé par l'utilisateur
$ticket = new Ticket(
    12,
    "Ordinateur ne démarre plus",
    "Le PC du bureau 12 reste sur un écran noir.",
    "haute",
    "ouvert",
    $client
);

echo "--- Ticket juste après sa création ---" . PHP_EOL;
$ticket->display();

// 4. Affectation au technicien
$ticket->assignTo($technician);

// 5. Deux commentaires
$comment1 = new Comment(1, $ticket, $client, "L'écran reste noir même après un redémarrage.");
$comment2 = new Comment(2, $ticket, $technician, "Je passe au bureau 12 dans 10 minutes.");

// 6. Les commentaires sont ajoutés au ticket
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// 7. Affichage final
echo PHP_EOL . "--- Ticket après affectation et commentaires ---" . PHP_EOL;
$ticket->display();
