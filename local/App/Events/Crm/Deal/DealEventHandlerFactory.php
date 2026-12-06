<?php
namespace App\Events\Crm\Deal;

use App\Events\Crm\Deal\AllDealEventHandler;

class DealEventHandlerFactory
{
    public static function create(?int $categoryId = 0): DealEventHandlerInterface
    {
        // Если categoryId = 0 (общая воронка), можно вернуть базовый обработчик
        if (!$categoryId) {
            return new AllDealEventHandler();
        }

        // Формируем имя класса по ID воронки
        $className = __NAMESPACE__ . '\\Deal\\DealCategory' . $categoryId . 'EventHandler';
        
        if (class_exists($className)) {
            return new $className;
        }

        return new AllDealEventHandler();
    }
}