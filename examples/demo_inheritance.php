<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Technician;

echo "===== Démonstration de l'héritage =====" . PHP_EOL . PHP_EOL;

$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");
$technician = new Technician(2, "Erwin Smith", "erwin.smith@helpdesk.test", "Réseau");

echo "--- Client ---" . PHP_EOL;
echo "Id : " . $client->getId() . PHP_EOL;
echo "Nom : " . $client->getName() . PHP_EOL;
echo "E-mail : " . $client->getEmail() . PHP_EOL;
echo "Rôle : " . $client->getRole() . PHP_EOL . PHP_EOL;

echo "--- Technicien ---" . PHP_EOL;
echo "Id : " . $technician->getId() . PHP_EOL;
echo "Nom : " . $technician->getName() . PHP_EOL;
echo "E-mail : " . $technician->getEmail() . PHP_EOL;
echo "Rôle : " . $technician->getRole() . PHP_EOL;
echo "Spécialité : " . $technician->getSpeciality() . PHP_EOL . PHP_EOL;

echo "--- Les deux manipulés comme des User ---" . PHP_EOL;
$users = [$client, $technician];

foreach ($users as $user) {
    echo $user->getDisplayName() . PHP_EOL;
}
