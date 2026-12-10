<?php

namespace App\Entities;

use App\Interfaces\NotifiableInterface;
use InvalidArgumentException;

class Comment implements NotifiableInterface
{
    private int $id;
    private Ticket $ticket;
    private User $author;
    private string $content;

    public function __construct(int $id, Ticket $ticket, User $author, string $content)
    {
        if (trim($content) === '') {
            throw new InvalidArgumentException('Le commentaire ne peut pas etre vide.');
        }

        $this->id = $id;
        $this->ticket = $ticket;
        $this->author = $author;
        $this->content = trim($content);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTicket(): Ticket
    {
        return $this->ticket;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire de ' . $this->author->getName()
            . ' a été ajouté au ticket #' . $this->ticket->getId() . '.';
    }
}