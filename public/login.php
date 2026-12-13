<?php

require_once __DIR__ . '/../config/bootstrap.php';

use App\Security\Auth;
use App\Security\Csrf;

// Déjà connecté : direction la liste des tickets
if (Auth::user() !== null) {
    header('Location: tickets.php');
    exit;
}

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::check();

    $email = postValue('email');
    $user = $authService->authenticate($email, postValue('password'));

    if ($user === null) {
        // Même message pour un e-mail inconnu ou un mauvais mot de passe
        $error = 'E-mail ou mot de passe incorrect.';
    } else {
        Auth::login($user);
        header('Location: tickets.php');
        exit;
    }
}

require __DIR__ . '/../templates/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3">Connexion</h1>

                <?php if ($error !== null): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control" type="email" id="email" name="email" required value="<?= e($email) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Mot de passe</label>
                        <input class="form-control" type="password" id="password" name="password" required>
                    </div>

                    <button class="btn btn-primary w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
