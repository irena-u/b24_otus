<?php

namespace App\Events;

use App\Debug\Log;

class AllIblockEventHandler implements EventHandlerInterface
{
    public function onAfterAdd(array $fields): array
    {
        
        // Log::addLog('onAfterAdd');
        // Log::addLog($fields);
        return $fields;
    }

    public function onAfterUpdate(array $fields): array
    {
        // Log::addLog('onAfterUpdate');
        // Log::addLog($fields);
        return $fields;
    }

    public function onBeforeDelete(array $fields): array
    {
        // Log::addLog('onBeforeDelete');
        // Log::addLog($fields);
        return $fields;
    }
}
