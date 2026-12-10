<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../tests/outils.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

echo "===== Test de TicketNotFoundException =====" . PHP_EOL;

$service = new TicketService(new InMemoryTicketRepository());
$livai = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");
$service->createTicket('Imprimante en panne', 'Bourrage papier au 2e étage.', $livai);

// 1. Consulter un ticket existant
verifier($service->getTicket(1)->getTitle() === 'Imprimante en panne', "Le ticket 1 existe et est retrouvé");

// 2 et 3. Consulter un ticket inexistant declenche la bonne exception
try {
    $service->getTicket(999);
    verifier(false, "Le ticket 999 ne doit pas exister");
} catch (TicketNotFoundException $e) {
    verifier(true, "TicketNotFoundException déclenchée pour le ticket 999");

    // 4. Le message contient l'identifiant
    verifier(str_contains($e->getMessage(), '999'), "Le message contient l'id : " . $e->getMessage());
}

// 5. Gere par le controleur : l'application ne s'arrete pas
$controller = new TicketController($service);
$result = $controller->show(999);
verifier($result['success'] === false, "Le contrôleur gère l'erreur : " . $result['error']);

echo PHP_EOL . "Le script continue normalement après l'erreur." . PHP_EOL;
