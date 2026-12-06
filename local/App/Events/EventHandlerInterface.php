<?php

namespace App\Events;

interface EventHandlerInterface
{
    public function onAfterAdd(array $fields): array;
    public function onAfterUpdate(array $fields): array;
    public function onBeforeDelete(array $fields): array;
}
