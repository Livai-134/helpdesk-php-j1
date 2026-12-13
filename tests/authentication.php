<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/outils.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

echo "===== Tests de l'authentification =====" . PHP_EOL;

$pdo = Database::getConnection();
$users = new UserRepository($pdo);
$auth = new AuthService($users);

$email = 'test.auth.' . time() . '@helpdesk.test';
$userId = $users->create('Test', 'Auth', $email, password_hash('MotDePasseTest123!', PASSWORD_DEFAULT));

// Le mot de passe n'est jamais stocké en clair
$row = $users->findByEmail($email);
verifier($row['password'] !== 'MotDePasseTest123!', "Le mot de passe n'est pas stocké en clair");
verifier(str_starts_with($row['password'], '$2y$'), "Le mot de passe est stocké sous forme de hash");

// 1. E-mail et mot de passe valides
$user = $auth->authenticate($email, 'MotDePasseTest123!');
verifier($user !== null && (int) $user['id'] === $userId, "Connexion avec des identifiants valides");

// 2. E-mail inconnu
verifier($auth->authenticate('inconnu@helpdesk.test', 'MotDePasseTest123!') === null, "Un e-mail inconnu est refusé");

// 3. Mauvais mot de passe
verifier($auth->authenticate($email, 'mauvais') === null, "Un mauvais mot de passe est refusé");

// Les espaces autour de l'e-mail sont ignorés
verifier($auth->authenticate('  ' . $email . '  ', 'MotDePasseTest123!') !== null, "Les espaces autour de l'e-mail sont ignorés");

$users->delete($userId);

echo PHP_EOL . "Les tests de session (pages protégées, déconnexion) se font dans le navigateur : voir le README." . PHP_EOL;
