<?php

require_once __DIR__ . '/../config/bootstrap.php';

use App\Security\Auth;
use App\Security\Csrf;

$currentUser = Auth::requireLogin();
$tickets = $ticketController->listFor($currentUser);

// Message et valeurs laissés par la page de création en cas d'erreur (affichés une seule fois)
$error = $_SESSION['flash_error'] ?? null;
$old = $_SESSION['old'] ?? ['title' => '', 'description' => '', 'priority' => 'normale'];
unset($_SESSION['flash_error'], $_SESSION['old']);

$priorities = ['basse' => 'Basse', 'normale' => 'Normale', 'haute' => 'Haute', 'critique' => 'Critique'];

require __DIR__ . '/../templates/header.php';
?>
<div class="row g-4">
    <div class="col-lg-8">
        <h1 class="h4 mb-3">
            <?= $currentUser['role'] === 'user' ? 'Mes tickets' : 'Tous les tickets' ?>
        </h1>

        <div class="table-responsive">
        <table class="table table-striped table-hover bg-white shadow-sm align-middle">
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
                        <td><?= priorityBadge($ticket->getPriority()) ?></td>
                        <td><?= statusBadge($ticket->getStatus()) ?></td>
                        <td><?= e($ticket->getCreator()->getName()) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($tickets) === 0): ?>
                    <tr><td colspan="5" class="text-center text-muted">Aucun ticket pour le moment.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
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
                        <input class="form-control" id="title" name="title" required maxlength="180" value="<?= e($old['title']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required minlength="10"><?= e($old['description']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="priority">Priorité</label>
                        <select class="form-select" id="priority" name="priority">
                            <?php foreach ($priorities as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $old['priority'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button class="btn btn-primary w-100">Créer le ticket</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
