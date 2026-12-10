<?php

namespace App\Interfaces;

interface NotifiableInterface
{
    public function getNotificationMessage(): string;
}
