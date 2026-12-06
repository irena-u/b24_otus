<?php

namespace App\Events\Crm\Deal;

use App\Events\Crm\Deal\DealEventHandlerInterface;
use App\Debug\Log;

class AllDealEventHandler implements DealEventHandlerInterface
{
    public function onBeforeAdd(array &$fields): bool
    {
        return true;
    }
    public function onAfterAdd(array $fields): void
    {
        // Log::addLog('Сделка добавлена');
        // Log::addLog($fields);
    }
    public function onBeforeUpdate(array &$fields): bool
    {
        return true;
    }
    public function onAfterUpdate(array $fields): void
    {   
        // Log::addLog('Сделка обновлена');
        // Log::addLog($fields);
    }
    public function onBeforeDelete(array $fields): bool
    {
        // Log::addLog('Сделка на удаление onBeforeDelete');
        // Log::addLog($fields);
        return $fields['ID'];
    }
    public function onAfterDelete(int $id): void
    { /* ... */
    }
}
