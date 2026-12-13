<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/outils.php';

use App\Database\Database;

echo "===== Tests de la connexion PDO =====" . PHP_EOL;

// 1. Connexion avec les bons paramètres
$pdo = Database::getConnection();
verifier($pdo instanceof PDO, "La connexion à la base helpdesk fonctionne");

// 2. Plusieurs appels réutilisent la même connexion
verifier(Database::getConnection() === $pdo, "Deux appels renvoient la même connexion");

$config = require __DIR__ . '/../config/database.php';

// 3. Nom de base incorrect
try {
    Database::connect(array_merge($config, ['name' => 'base_inexistante']));
    verifier(false, "Une base inexistante est refusée");
} catch (RuntimeException $e) {
    verifier(true, "Une base inexistante est refusée");
    verifier($e->getMessage() === 'Connexion a la base impossible.', "L'utilisateur voit un message simple");
}

// 4. Mot de passe incorrect
try {
    Database::connect(array_merge($config, ['password' => 'mauvais_mot_de_passe']));
    verifier(false, "Un mauvais mot de passe est refusé");
} catch (RuntimeException $e) {
    verifier(true, "Un mauvais mot de passe est refusé");

    // 5. Aucun identifiant ne fuit dans le message
    verifier(
        !str_contains($e->getMessage(), $config['user']) && !str_contains($e->getMessage(), 'mauvais_mot_de_passe'),
        "Le message ne contient ni l'utilisateur ni le mot de passe"
    );
}