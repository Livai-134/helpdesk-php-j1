<?php

namespace App\Entities;

use InvalidArgumentException;

class Technician extends User
{
    private string $speciality;

    public function __construct(int $id, string $name, string $email, string $speciality)
    {
        parent::__construct($id, $name, $email);

        if (trim($speciality) === '') {
            throw new InvalidArgumentException('La specialite ne peut pas etre vide.');
        }

        $this->speciality = trim($speciality);
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}
