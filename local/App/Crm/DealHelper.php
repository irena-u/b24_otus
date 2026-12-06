<?php

namespace App\Crm;

use Bitrix\Crm\DealTable;
use Bitrix\Main\Loader;

class DealHelper
{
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

        if (!Loader::includeModule('crm')) {
            return null;
        }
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
}
