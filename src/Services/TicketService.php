<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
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

        if (trim($description) === '') {
            throw new InvalidArgumentException('La description du ticket est obligatoire.');
        }

        // Un nouveau ticket est toujours ouvert au depart
        $ticket = new Ticket(
            $this->nextId(),
            trim($title),
            trim($description),
            $priority,
            'ouvert',
            $requester
        );

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new RuntimeException('Ticket introuvable : identifiant ' . $id . '.');
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === 'ferme') {
            throw new RuntimeException('Le ticket ' . $id . ' est deja ferme.');
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (!$deleted) {
            throw new RuntimeException('Impossible de supprimer : le ticket ' . $id . " n'existe pas.");
        }
    }

    // Le prochain id = le plus grand id deja utilise + 1
    private function nextId(): int
    {
        $maxId = 0;

        foreach ($this->repository->findAll() as $ticket) {
            if ($ticket->getId() > $maxId) {
                $maxId = $ticket->getId();
            }
        }

        return $maxId + 1;
    }
}
