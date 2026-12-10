<?php

// 1. Charger l'autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

// 2, 3 et 4. Assembler les couches : repository -> service -> controleur
$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

// Petite fonction d'affichage pour la liste
function afficherListe(array $tickets): void
{
    foreach ($tickets as $ticket) {
        echo "  #" . $ticket->getId() . " " . $ticket->getTitle() . " - " . $ticket->getStatus()->value . PHP_EOL;
    }
}

echo "===== Scenario Helpdesk - Jour 3 =====" . PHP_EOL . PHP_EOL;

// 1. Creer un utilisateur demandeur
$livai = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");
echo "Demandeur : " . $livai->getDisplayName() . PHP_EOL . PHP_EOL;

// 2. Premier ticket
$result = $controller->create("Écran noir au démarrage", "Le PC du bureau 12 reste sur un écran noir.", $livai, "haute");
echo "Ticket créé : " . $result['ticket']->getTitle() . PHP_EOL;

// 3. Deuxieme ticket
$result = $controller->create("Problème de messagerie", "Impossible d'ouvrir Outlook depuis ce matin.", $livai);
echo "Ticket créé : " . $result['ticket']->getTitle() . PHP_EOL . PHP_EOL;

// 4. Afficher la liste
echo "Liste des tickets :" . PHP_EOL;
afficherListe($controller->index());
echo PHP_EOL;

// 5. Consulter le premier ticket
$result = $controller->show(1);
echo "Détail du ticket 1 :" . PHP_EOL;
$result['ticket']->display();

// 6. Fermer le premier ticket
$result = $controller->close(1);
echo "Fermeture du ticket 1 : " . ($result['success'] ? "OK" : $result['error']) . PHP_EOL . PHP_EOL;

// 7 et 8. Afficher a nouveau la liste : le ticket 1 doit etre ferme
echo "Liste après fermeture :" . PHP_EOL;
afficherListe($controller->index());
echo PHP_EOL;

// 9 et 10. Fermer une deuxieme fois : le service doit refuser
$result = $controller->close(1);
if ($result['success'] === false) {
    echo "Deuxième fermeture refusée : " . $result['error'] . PHP_EOL;
}

// Bonus : consulter un ticket qui n'existe pas
$result = $controller->show(999);
echo "Consultation du ticket 999 : " . $result['error'] . PHP_EOL;
