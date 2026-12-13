<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\TicketStatus;
use App\Entities\User;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\TicketRepositoryInterface;
use App\Repositories\UserRepository;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository,
        private ?UserRepository $users = null
    ) {
    }

    public function createTicket(
        string $title,
        string $description,
        User $requester,
        string $priority = 'normale'
    ): Ticket {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Le titre du ticket est obligatoire.');
        }

        if (mb_strlen(trim($description)) < 10) {
            throw new InvalidArgumentException('La description doit contenir au moins 10 caracteres.');
        }

        $allowedPriorities = ['basse', 'normale', 'haute', 'critique'];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        // Avec la base de donnees, l'auteur doit exister dans la table users
        if ($this->users !== null && $this->users->findById($requester->getId()) === null) {
            throw new InvalidArgumentException('Utilisateur inconnu.');
        }

        // Un nouveau ticket est toujours ouvert au depart. L'id 0 sera remplace par celui du repository.
        $ticket = new Ticket(
            0,
            trim($title),
            trim($description),
            $priority,
            TicketStatus::OPEN,
            $requester
        );

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException($id);
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function getTicketsForUser(int $userId): array
    {
        return $this->repository->findByUserId($userId);
    }

    // Règle des droits : un utilisateur voit ses propres tickets, un technicien ou un admin les voit tous
    public function canAccess(Ticket $ticket, int $userId, string $role): bool
    {
        if ($role === 'technician' || $role === 'admin') {
            return true;
        }

        return $ticket->getCreator()->getId() === $userId;
    }

    public function getTicketsVisibleBy(int $userId, string $role): array
    {
        if ($role === 'technician' || $role === 'admin') {
            return $this->getAllTickets();
        }

        return $this->getTicketsForUser($userId);
    }

    // Seuls les techniciens et les administrateurs font avancer le statut d'un ticket
    public function canChangeStatus(string $role): bool
    {
        return $role === 'technician' || $role === 'admin';
    }

    public function changeStatus(int $id, TicketStatus $newStatus): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === TicketStatus::CLOSED) {
            throw new RuntimeException('Le ticket ' . $id . ' est ferme, son statut ne peut plus changer.');
        }

        if ($newStatus === TicketStatus::IN_PROGRESS) {
            $ticket->startProgress();
        } elseif ($newStatus === TicketStatus::CLOSED) {
            $ticket->close();
        } else {
            throw new InvalidArgumentException('Un ticket ne peut pas revenir au statut ouvert.');
        }

        return $this->repository->save($ticket);
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === TicketStatus::CLOSED) {
            throw new RuntimeException('Le ticket ' . $id . ' est deja ferme.');
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (!$deleted) {
            throw new TicketNotFoundException($id);
        }
    }
}
