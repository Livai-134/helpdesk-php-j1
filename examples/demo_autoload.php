<?php

// Aucun require de classe : tout est charge par l'autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../tests/outils.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

echo "===== Test de l'autoloading PSR-4 =====" . PHP_EOL;

// 1. Instancier une entite
$client = new Client(1, "Hange Zoe", "hange.zoe@helpdesk.test");
verifier($client instanceof Client, "La classe App\\Entities\\Client est chargée automatiquement");

$technician = new Technician(2, "Erwin Smith", "erwin.smith@helpdesk.test", "Réseau");
verifier($technician instanceof Technician, "La classe App\\Entities\\Technician est chargée automatiquement");

// 2. Instancier le service (il charge aussi le repository et l'interface)
$service = new TicketService(new InMemoryTicketRepository());
verifier($service instanceof TicketService, "La classe App\\Services\\TicketService est chargée automatiquement");

// 3. Aucune erreur "Class not found" : le script arrive jusqu'ici
echo PHP_EOL . "Aucune erreur de classe introuvable." . PHP_EOL;
