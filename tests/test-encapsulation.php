<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");

$ticket = new Ticket(
    4,
    "Écran qui clignote",
    "L'écran du poste 8 clignote depuis ce matin.",
    "normale",
    "ouvert",
    $client
);

echo "Test 1 : lire le titre avec getTitle()" . PHP_EOL;
echo "Titre : " . $ticket->getTitle() . PHP_EOL . PHP_EOL;

echo "Test 2 : modifier le titre avec une valeur valide" . PHP_EOL;
$ticket->changeTitle("Écran HS");
echo "Nouveau titre : " . $ticket->getTitle() . PHP_EOL . PHP_EOL;

echo "Test 3 : modifier le titre avec une chaîne vide" . PHP_EOL;
try {
    $ticket->changeTitle("   ");
} catch (InvalidArgumentException $e) {
    echo "Exception : " . $e->getMessage() . PHP_EOL;
}
echo "Le titre est toujours : " . $ticket->getTitle() . PHP_EOL . PHP_EOL;

echo "Test 4 : définir la priorité \"urgente++\"" . PHP_EOL;
try {
    $ticket->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo "Exception : " . $e->getMessage() . PHP_EOL;
}
echo "La priorité est toujours : " . $ticket->getPriority() . PHP_EOL . PHP_EOL;

echo "Test 5 : définir la priorité \"critique\"" . PHP_EOL;
$ticket->changePriority("critique");
echo "Nouvelle priorité : " . $ticket->getPriority() . PHP_EOL . PHP_EOL;

echo "Test 6 : accéder directement à une propriété privée" . PHP_EOL;
try {
    $ticket->priority = "priorite_inconnue";
} catch (Error $e) {
    echo "Erreur PHP : " . $e->getMessage() . PHP_EOL;
}
echo "La priorité est toujours : " . $ticket->getPriority() . PHP_EOL;
