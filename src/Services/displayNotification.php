<?php

use App\Interfaces\NotifiableInterface;

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}
