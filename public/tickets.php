<?php

require_once __DIR__ . '/../config/bootstrap.php';

use App\Security\Auth;
use App\Security\Csrf;

$currentUser = Auth::requireLogin();
$tickets = $ticketController->listFor($currentUser);

// Message laissé par la page de création en cas d'erreur
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

require __DIR__ . '/../templates/header.php';
?>
<div class="row g-4">
    <div class="col-lg-8">
        <h1 class="h4 mb-3">
            <?= $currentUser['role'] === 'user' ? 'Mes tickets' : 'Tous les tickets' ?>
        </h1>

        <table class="table table-striped bg-white shadow-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Demandeur</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?= $ticket->getId() ?></td>
                        <td><a href="ticket.php?id=<?= $ticket->getId() ?>"><?= e($ticket->getTitle()) ?></a></td>
                        <td><?= e($ticket->getPriority()) ?></td>
                        <td><span class="badge text-bg-secondary"><?= e($ticket->getStatus()->value) ?></span></td>
                        <td><?= e($ticket->getCreator()->getName()) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($tickets) === 0): ?>
                    <tr><td colspan="5" class="text-center text-muted">Aucun ticket pour le moment.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">Nouveau ticket</h2>

                <?php if ($error !== null): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="ticket-create.php">
                    <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="title">Titre</label>
                        <input class="form-control" id="title" name="title" required maxlength="180">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required minlength="10"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="priority">Priorité</label>
                        <select class="form-select" id="priority" name="priority">
                            <option value="basse">Basse</option>
                            <option value="normale" selected>Normale</option>
                            <option value="haute">Haute</option>
                            <option value="critique">Critique</option>
                        </select>
                    </div>

                    <button class="btn btn-primary w-100">Créer le ticket</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
