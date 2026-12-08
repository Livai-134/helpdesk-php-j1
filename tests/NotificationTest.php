<?php

require_once __DIR__ . '/outils.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Service/displayNotification.php';

echo "===== Tests de l'interface et du polymorphisme =====" . PHP_EOL;

$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");
$technician = new Technician(2, "Erwin Smith", "erwin.smith@helpdesk.test", "Réseau");
$ticket = new Ticket(12, "Connexion impossible", "Le poste ne trouve pas le réseau.", "normale", "ouvert", $client);
$comment = new Comment(1, $ticket, $technician, "Je regarde le switch de l'étage.");

// 1 et 2. Les deux classes implémentent l'interface
verifier($ticket instanceof NotifiableInterface, "Ticket implémente NotifiableInterface");
verifier($comment instanceof NotifiableInterface, "Comment implémente NotifiableInterface");

// 3. Les deux classes retournent le bon message
verifier(
    $ticket->getNotificationMessage() === 'Le ticket #12 "Connexion impossible" est actuellement ouvert.',
    "Le ticket retourne le bon message"
);
verifier(
    $comment->getNotificationMessage() === 'Un nouveau commentaire de Erwin Smith a été ajouté au ticket #12.',
    "Le commentaire retourne le bon message"
);

// Le message du ticket suit son état
$ticket->close();
verifier(
    $ticket->getNotificationMessage() === 'Le ticket #12 "Connexion impossible" est actuellement fermé.',
    "Le message du ticket change quand il est fermé"
);

// 4. Appel de la fonction avec un ticket
echo PHP_EOL . "Appel avec un ticket :" . PHP_EOL;
displayNotification($ticket);

// 5. Appel de la fonction avec un commentaire
echo PHP_EOL . "Appel avec un commentaire :" . PHP_EOL;
displayNotification($comment);

// 6. Parcours d'une collection d'objets notifiables
echo PHP_EOL . "Parcours d'une collection :" . PHP_EOL;
$items = [$ticket, $comment];

foreach ($items as $item) {
    displayNotification($item);
}
