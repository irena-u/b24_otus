<?php

namespace App\Events;

use App\Debug\Log;

class AllIblockEventHandler implements EventHandlerInterface
{
    private static bool $handlerDisallow = false; 

    public function onAfterAdd(array $fields): array
    {
            Log::addLog('onAfterAdd');
            Log::addLog($fields);
            return $fields; 
    }

    public function onAfterUpdate(array $fields): array
    {
        /* проверяем, что обработчик уже запущен */
      if (self::$handlerDisallow)
      { 
        Log::addLog('выход из обработчика');
           return $fields; 
      }
       /* взводим флаг запуска */
      self::$handlerDisallow = true; 
        // Log::addLog('onAfterUpdate');
        // Log::addLog($fields);
    /* вновь разрешаем запускать обработчик */ 
      self::$handlerDisallow = false;
        return $fields;
    }

    public function onBeforeDelete(array $fields): array
    {
        // Log::addLog('onBeforeDelete');
        // Log::addLog($fields);
        return $fields;
    }
}
