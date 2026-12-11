<?php

use Bitrix\Main\EventManager;
use App\Events\EventHandlerFactory;
use App\Iblock\Helper;
use App\Events\Crm\Deal\DealEventHandlerFactory;
use App\Crm\DealHelper;
use App\Debug\Log;

$eventManager = EventManager::getInstance();

/**
 * Названия события для ORM-классов, в том числе, для Highload-блоков:
 * Название события которое нужно\ передать во второй аргумент функции addEventHandler сторит по формуле
 * "поле NAME из таблицы b_hlblock_entity" + событие из списка ниже 
 * OnBeforeAdd
 * OnAfterAdd
 * OnBeforeUpdate
 * OnAfterUpdate
 * OnBeforeDelete
 */

// Правило именования событий: <имя_hl_block><имя_события>
// $eventManager->addEventHandler('', 'PantoneColorsOnBeforeAdd', [
//     '\Otus\Hlblock\Event',
//     'onBeforeElementAdd'
// ]);

// $eventManager->addEventHandler('main', 'OnBeforeProlog', [
//     '\Otus\Events\Main',
//     'beforePrologHandler',
// ]);

//регистрация обработчиков инофблоков

$eventManager->addEventHandler('iblock', 'OnAfterIblockElementAdd', function (array &$fields) {
    $handler = EventHandlerFactory::create($fields['IBLOCK_ID']);
    $fields = $handler?->onAfterAdd($fields);
    return $fields;
});

$eventManager->addEventHandler('iblock', 'OnAfterIblockElementUpdate', function (array &$fields) {
    $handler = EventHandlerFactory::create($fields['IBLOCK_ID']);
    $fields = $handler?->onAfterUpdate($fields);
    return $fields;
});

$eventManager->addEventHandler('iblock', 'OnBeforeIBlockElementDelete', function (int &$id) {

    //получаем элемент инфоблока, чтобы узнать ID инфоблока
    $fields = Helper::getIblockElementFields($id);
    if (empty($fields) || !$fields['IBLOCK_ID']) {
        return $id;
    }

    $handler = EventHandlerFactory::create($fields['IBLOCK_ID']);
    $fields = $handler?->onBeforeDelete($fields);
    return $id;
});

// Регистрация обработчиков для сделок
$eventManager->addEventHandlerCompatible('crm', 'OnAfterCrmDealAdd', function (&$fields) {
    $handler = DealEventHandlerFactory::create((int)($fields['CATEGORY_ID'] ?? 0));
    $handler?->onAfterAdd($fields);
    return true;
});

$eventManager->addEventHandlerCompatible('crm', 'OnAfterCrmDealUpdate', function (&$fields) {
    $handler = DealEventHandlerFactory::create((int)($fields['CATEGORY_ID'] ?? 0));
    $handler?->onAfterUpdate($fields);
    return true;
});

$eventManager->addEventHandlerCompatible('crm', 'OnBeforeCrmDealDelete', function ($id) {

    //получаем поля сделки
    $fields = DealHelper::getCrmDealFields($id);

    if (empty($fields)) {
        return $id;
    }

    $handler = DealEventHandlerFactory::create((int)($fields['CATEGORY_ID'] ?? 0));
    $handler?->onBeforeDelete($fields['ID']);
    return $id;
});
