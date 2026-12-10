<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../tests/outils.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Entities\TicketStatus;

echo "===== Demo du controleur =====" . PHP_EOL;

$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));
$livai = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");

// 5. Creer des tickets depuis le controleur
$result = $controller->create('Ordinateur en panne', 'Le poste ne demarre plus.', $livai);
verifier($result['success'] === true, "Ticket créé depuis le contrôleur");
$controller->create('Problème Wi-Fi', 'Le Wi-Fi coupe souvent.', $livai);

// Une creation invalide renvoie une erreur
$result = $controller->create('', 'Sans titre', $livai);
verifier($result['success'] === false, "Création refusée : " . ($result['error'] ?? ''));

// 1 et 2. Afficher la liste
$tickets = $controller->index();
verifier(count($tickets) === 2, "index() retourne 2 tickets");

// 3. Detail avec un id valide
$result = $controller->show(1);
verifier($result['success'] && $result['ticket']->getTitle() === 'Ordinateur en panne', "show(1) retourne le bon ticket");

// 4. Detail avec un id inexistant
$result = $controller->show(999);
verifier($result['success'] === false, "show(999) : " . ($result['error'] ?? ''));

// 6. Fermer un ticket depuis le controleur
$result = $controller->close(1);
verifier($result['success'] && $result['ticket']->getStatus() === TicketStatus::CLOSED, "close(1) ferme le ticket");

// 7. Les regles metier restent appliquees (pas de double fermeture)
$result = $controller->close(1);
verifier($result['success'] === false, "Deuxième fermeture refusée : " . ($result['error'] ?? ''));
