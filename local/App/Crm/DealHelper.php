<?php

namespace App\Crm;

use Bitrix\Crm\DealTable;
use Bitrix\Main\Loader;
use Bitrix\Crm\Service\Container;
use App\Debug\Log;

class DealHelper
{
    public function __construct()
    {
        if (!Loader::includeModule('crm')) {
            return false;
        }
    }
    /**
     * Получить поля сделки
     *
     * @param integer $id
     * @return array
     */
    public static function getCrmDealFields(int $id): array
    {
        if (!$id) {
            return null;
        }

        $fields = [];


        $dbEntity = DealTable::getList([
            'select' => [
                'ID',
                'TITLE',
                'CATEGORY_ID'
            ],
            'filter' => [
                '=ID' => $id
            ],
            'limit' => 1,
        ]);
        if (!$dbEntity) {
            return null;
        }
        foreach ($dbEntity as $entity) {
            $fields = $entity;
        }

        return $fields;
    }

    /**
     * Добавляет сделку
     *
     * @param array $fields
     * @return int
     */
    public function add(array $fields): int
    {
        $newId = 0;
        $dealFactory = Container::getInstance()->getFactory(\CCrmOwnerType::Deal);

        $newDeal = $dealFactory->createItem([
            'TITLE' => $fields['NAME'],
            'OPPORTUNITY' => $fields['OPPORTUNITY'],
            'ASSIGNED_BY_ID' => $fields['ASSIGNED_BY_ID'],
        ]);
        $operation = $dealFactory->getAddOperation($newDeal);
        $operation->disableAfterSaveActions();   // отключаем действия после сохранения

        $operationResult = $operation->launch();

        if (!$operationResult->isSuccess()) {
            // Обработка ошибок
            throw new \RuntimeException(
                implode(', ', $operationResult->getErrorMessages())
            );
        }

        $newId = $newDeal->getId();

        return $newId;
    }

    /**
     * Обновляет сделку
     *
     * @param array $fields
     * @return void
     */
    public function update(array $fields): void
    {
        $dealId = $fields['DEAL_ID'];
        $dealFactory = Container::getInstance()->getFactory(\CCrmOwnerType::Deal);

        $deal = $dealFactory->getItem($dealId);
        if (!$deal) {
            return;
        }
        $deal->set('TITLE', $fields['NAME']);
        $deal->set('OPPORTUNITY', $fields['OPPORTUNITY']);
        $deal->set('ASSIGNED_BY_ID', $fields['ASSIGNED_BY_ID']);

        $operation = $dealFactory->getUpdateOperation($deal);
        $operation->disableAfterSaveActions();   // отключаем действия после сохранения

        $operationResult = $operation->launch();

        if (!$operationResult->isSuccess()) {
            // Обработка ошибок
            throw new \RuntimeException(
                implode(', ', $operationResult->getErrorMessages())
            );
        }

    }

    /**
     * Удаляет сделку
     *
     * @param integer $id
     * @return void
     */
    public function delete(int $id): void
    {

        $dealFactory = Container::getInstance()->getFactory(\CCrmOwnerType::Deal);

        $deal = $dealFactory->getItem($id);
        if (!$deal) {
            return;
        }

        $operation = $dealFactory->getDeleteOperation($deal);
        $operation->disableAfterSaveActions();   // отключаем все действия, метод единый для update и delete

        $operationResult = $operation->launch();

        if (!$operationResult->isSuccess()) {
            // Обработка ошибок
            throw new \RuntimeException(
                implode(', ', $operationResult->getErrorMessages())
            );
        }

    }
}
