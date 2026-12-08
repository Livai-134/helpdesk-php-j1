<?php

require_once __DIR__ . '/outils.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

echo "===== Tests de l'héritage =====" . PHP_EOL;

// 1. User est abstraite : new User() doit provoquer une erreur
try {
    $user = new User(99, "Test", "test@helpdesk.test");
    verifier(false, "Impossible d'instancier User directement");
} catch (Error $e) {
    verifier(true, "Impossible d'instancier User directement");
}

$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");
$technician = new Technician(2, "Erwin Smith", "erwin.smith@helpdesk.test", "Réseau");

// 2. Le client a un nom et un e-mail (méthodes héritées de User)
verifier($client->getName() === "Livai Ackerman", "Le client a le bon nom");
verifier($client->getEmail() === "livai.ackerman@helpdesk.test", "Le client a le bon e-mail");

// 3. Le technicien a un nom et un e-mail (méthodes héritées de User)
verifier($technician->getName() === "Erwin Smith", "Le technicien a le bon nom");
verifier($technician->getEmail() === "erwin.smith@helpdesk.test", "Le technicien a le bon e-mail");

// 4 et 5. Chaque classe redéfinit getRole()
verifier($client->getRole() === "Client", "Le rôle du client est Client");
verifier($technician->getRole() === "Technicien", "Le rôle du technicien est Technicien");

// 6. Spécialité du technicien
verifier($technician->getSpeciality() === "Réseau", "La spécialité du technicien est Réseau");

// 7. Les deux objets sont des User
verifier($client instanceof User, "Le client est un User");
verifier($technician instanceof User, "Le technicien est un User");

// Validations héritées de User
try {
    new Client(3, "   ", "vide@helpdesk.test");
    verifier(false, "Un nom vide est refusé");
} catch (InvalidArgumentException $e) {
    verifier(true, "Un nom vide est refusé");
}

try {
    new Technician(4, "Mikasa Ackerman", "pas-un-email", "Système");
    verifier(false, "Un e-mail invalide est refusé");
} catch (InvalidArgumentException $e) {
    verifier(true, "Un e-mail invalide est refusé");
}
