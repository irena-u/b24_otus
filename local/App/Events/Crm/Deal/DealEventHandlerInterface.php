<?php
namespace App\Events\Crm\Deal;

interface DealEventHandlerInterface
{
    //public function onBeforeAdd(array &$fields): bool;
    public function onAfterAdd(array $fields): void;
    //public function onBeforeUpdate(array &$fields): bool;
    public function onAfterUpdate(array $fields): void;
    public function onBeforeDelete(int $id): bool;
    //public function onAfterDelete(int $id): void;
}
