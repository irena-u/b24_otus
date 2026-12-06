<?php

namespace App\Events;

use App\Iblock\Helper;

class EventHandlerFactory {
    public static function create(?int $iblockId): ?EventHandlerInterface
    {
        $iblockCode = Helper::getIblockCodeById($iblockId);
        if (null === $iblockCode) {
            return new AllIblockEventHandler();
        }

        $iblockCode = Helper::clearIblockCode($iblockCode);

        $className = __NAMESPACE__ . '\\' . $iblockCode . 'EventHandler';
        if (class_exists($className)) {
            return new $className;
        }

        return new AllIblockEventHandler();
    }

}
