<?php

require_once __DIR__ . '/../src/Entity/Ticket.php';

$ticket = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante du 2e étage n'imprime plus.",
    "normale",
    "ouvert"
);

echo "=== Avant les modifications ===" . PHP_EOL;
$ticket->display();

$ticket->changeTitle("Imprimante hors service");
$ticket->changePriority("haute");
$ticket->close();

echo "=== Après les modifications ===" . PHP_EOL;
$ticket->display();
