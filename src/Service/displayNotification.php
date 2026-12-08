<?php

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}
