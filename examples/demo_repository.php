<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../tests/outils.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;
use App\Entities\TicketStatus;

echo "===== Demo du repository en memoire =====" . PHP_EOL;

$repository = new InMemoryTicketRepository();
$livai = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");

// 1. On enregistre un premier ticket
$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "Écran noir au démarrage.", "haute", TicketStatus::OPEN, $livai);
$repository->save($ticket1);

// 2. Il est bien dans le repository
verifier($repository->findById(1) === $ticket1, "Le ticket 1 est enregistré");

// 3. On enregistre deux autres tickets
$repository->save(new Ticket(2, "Problème de connexion réseau", "Plus d'accès au réseau.", "normale", TicketStatus::OPEN, $livai));
$repository->save(new Ticket(3, "Installation d'un logiciel", "Besoin de VS Code.", "basse", TicketStatus::IN_PROGRESS, $livai));

// 4. findAll() retourne 3 tickets
verifier(count($repository->findAll()) === 3, "findAll() retourne 3 tickets");

echo PHP_EOL . "Liste des tickets :" . PHP_EOL;
foreach ($repository->findAll() as $ticket) {
    echo "- #" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus()->value . ")" . PHP_EOL;
}
echo PHP_EOL;

// findById(2) retourne le bon ticket
verifier($repository->findById(2)->getTitle() === "Problème de connexion réseau", "findById(2) retourne le ticket réseau");

// 5. Un id qui n'existe pas renvoie null
verifier($repository->findById(999) === null, "findById(999) retourne null");

// 6. On supprime un ticket existant
verifier($repository->delete(2) === true, "delete(2) retourne true");

// 7. Il n'est plus dans la liste
verifier($repository->findById(2) === null, "Le ticket 2 n'est plus dans le repository");
verifier(count($repository->findAll()) === 2, "Il reste 2 tickets");

// 8. Supprimer un id qui n'existe pas renvoie false
verifier($repository->delete(999) === false, "delete(999) retourne false");
