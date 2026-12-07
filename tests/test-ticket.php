<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le PC du bureau 12 reste sur un écran noir.",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "Outlook affiche une erreur de mot de passe.",
    "normale",
    "en_cours"
);

echo "Ticket " . $ticket1->id . " : " . $ticket1->title . PHP_EOL;
echo "Ticket " . $ticket2->id . " : " . $ticket2->title . PHP_EOL;

echo PHP_EOL . "On modifie la priorité du ticket 1" . PHP_EOL;
$ticket1->priority = "critique";

echo "Priorité du ticket 1 : " . $ticket1->priority . PHP_EOL;
echo "Priorité du ticket 2 : " . $ticket2->priority . PHP_EOL;
