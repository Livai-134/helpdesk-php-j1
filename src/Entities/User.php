<?php

namespace App\Entities;

use InvalidArgumentException;

abstract class User
{
    protected int $id;
    protected string $name;
    protected string $email;

    public function __construct(int $id, string $name, string $email)
    {
        $this->id = $id;
        $this->changeName($name);
        $this->changeEmail($email);
    }

    abstract public function getRole(): string;

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->name . " (" . $this->getRole() . ")";
    }

    public function changeName(string $newName): void
    {
        if (trim($newName) === '') {
            throw new InvalidArgumentException('Le nom ne peut pas etre vide.');
        }

        $this->name = trim($newName);
    }

    public function changeEmail(string $newEmail): void
    {
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        $this->email = $newEmail;
    }
}
