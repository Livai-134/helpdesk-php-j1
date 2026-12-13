<?php

namespace App\Repositories;

use App\Entities\Ticket;
use App\Entities\TicketStatus;
use PDO;

class TicketRepository implements TicketRepositoryInterface
{
    // Début commun des requêtes de lecture : le ticket + les informations de son créateur
    private const SELECT_TICKETS = '
        SELECT tickets.*, users.firstname, users.lastname, users.email, users.role, users.speciality
        FROM tickets
        INNER JOIN users ON users.id = tickets.user_id
    ';

    public function __construct(
        private PDO $pdo,
        private UserRepository $users
    ) {
    }

    public function findAll(): array
    {
        $statement = $this->pdo->query(self::SELECT_TICKETS . ' ORDER BY tickets.created_at DESC, tickets.id DESC');

        return $this->createTickets($statement->fetchAll());
    }

    public function findById(int $id): ?Ticket
    {
        $statement = $this->pdo->prepare(self::SELECT_TICKETS . ' WHERE tickets.id = :id');
        $statement->execute(['id' => $id]);

        $row = $statement->fetch();

        return $row ? $this->createTicket($row) : null;
    }

    public function findByUserId(int $userId): array
    {
        $statement = $this->pdo->prepare(
            self::SELECT_TICKETS . ' WHERE tickets.user_id = :user_id ORDER BY tickets.created_at DESC, tickets.id DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $this->createTickets($statement->fetchAll());
    }

    public function create(Ticket $ticket): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO tickets (title, description, priority, status, user_id)
             VALUES (:title, :description, :priority, :status, :user_id)'
        );

        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus()->value,
            'user_id' => $ticket->getCreator()->getId(),
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $ticket->assignId($id);

        return $id;
    }

    public function update(Ticket $ticket): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE tickets
             SET title = :title,
                 description = :description,
                 priority = :priority,
                 status = :status
             WHERE id = :id'
        );

        return $statement->execute([
            'id' => $ticket->getId(),
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus()->value,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM tickets WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    // Utilisée par le service : un ticket sans id (0) est créé, sinon il est mis à jour
    public function save(Ticket $ticket): Ticket
    {
        if ($ticket->getId() === 0) {
            $this->create($ticket);
        } else {
            $this->update($ticket);
        }

        return $ticket;
    }

    // Mapping : transforme une ligne SQL en objet Ticket
    private function createTicket(array $row): Ticket
    {
        $creator = $this->users->createUser([
            'id' => $row['user_id'],
            'firstname' => $row['firstname'],
            'lastname' => $row['lastname'],
            'email' => $row['email'],
            'role' => $row['role'],
            'speciality' => $row['speciality'],
        ]);

        return new Ticket(
            (int) $row['id'],
            $row['title'],
            $row['description'],
            $row['priority'],
            TicketStatus::from($row['status']),
            $creator
        );
    }

    private function createTickets(array $rows): array
    {
        $tickets = [];

        foreach ($rows as $row) {
            $tickets[] = $this->createTicket($row);
        }

        return $tickets;
    }
}