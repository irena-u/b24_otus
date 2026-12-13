<?php

namespace App\Iblock;

use App\Models\Lists\DealrequestPropertyValuesTable as DealrequestTable;
use Bitrix\Iblock\Elements\ElementDealrequestTable;
use Bitrix\Main\Loader;
use App\Debug\Log;

class DealrequestHelper
{
    public function __construct()
    {
        if (!Loader::includeModule('iblock')) {
            return false;
        }
    }

    /**
     * Добавить элемент инфоблока Заявки
     *
     * @param array $fields
     * @return void
     */
    public function add(array $fields): void
    {

        $itemFields = [
            "NAME" => $fields['TITLE'],
            "DEAL_ID" => $fields['ID'],
            "OPPORTUNITY" => $fields['OPPORTUNITY'].'|'.$fields['CURRENCY_ID'],
            "ASSIGNED_BY_ID" => $fields['ASSIGNED_BY_ID'],
        ];

        $newItem = DealrequestTable::add($itemFields);
    }

    /**
     * Найти элемент, который связан со сделкой по DEAL_ID
     *
     * @param int $dealId
     * @return int
     */
    public function getElementByDealId(int $dealId): int
    {
        $elementId = 0;
        // найти элемент инфоблока
        $item = DealrequestTable::query()
            ->setSelect([
                'ID' => 'ELEMENT.ID'
            ])
            ->where('DEAL_ID', $dealId)
            ->setLimit(1)
            ->exec();

        if ($item) {
            while ($arItem = $item->fetch()) {
                $elementId = $arItem['ID'];
            }
        }
        return $elementId;
    }

    /**
     * Найти элемент по ID и получить его свойства
     *
     * @param int $id
     * @return array
     */
    public function getElementById(int $id): array
    {
        $arResult = [];

        // найти элемент инфоблока и его свойства
        $item = DealrequestTable::query()
            ->setSelect([
                'ID' => 'ELEMENT.ID',
                'NAME' => 'ELEMENT.NAME',
                'DEAL_ID' => 'DEAL_ID',
                'OPPORTUNITY' => 'OPPORTUNITY',
                'ASSIGNED_BY_ID' => 'ASSIGNED_BY_ID',
            ])
            ->where('ID', $id)
            ->setLimit(1)
            ->exec();

        if ($item) {
            while ($arItem = $item->fetch()) {
                $arResult = $arItem;
                Log::addLog($arResult);
            }
        }
        return $arResult;
    }

    /**
     * Обновить элемент инфоблока
     *
     * @param array $fields
     * @return void
     */
    public function update(array $fields): void
    {

        $elementId = $this->getElementByDealId($fields['ID']);
        if (!$elementId) {
            return;
        }

        // обновить элемент. зачем я сделала хранение свойств в отдельной таблице... придется в два запроса
        // вероятно если сделок много, то хранить их отдельно будет правильным решением, но сейчас обновлять неудобно
        $itemFields = [
            "DEAL_ID" => $fields['ID'],
            "OPPORTUNITY" => $fields['OPPORTUNITY'].'|'.$fields['CURRENCY_ID'],
            "ASSIGNED_BY_ID" => $fields['ASSIGNED_BY_ID'],
        ];

        //обновляем свойства через ORM, чтобы не дергалось событие
        $updateItem = DealrequestTable::update($elementId, $itemFields);

        if (!Loader::includeModule('iblock')) {
            return;
        }

        //название в основной таблице тоже надо обновить
        $element = ElementDealrequestTable::query()
            ->where('ID', $elementId)
            ->fetchObject();

        if ($element) {

            $element->setName($fields['TITLE']);
            $result = $element->save();

            if (!$result->isSuccess()) {
                Log::addLog($result->getErrorMessages());
            }
        }
    }


    public function delete(int $id): void
    {
        // найти элемент инфоблока по DEAL_ID
        $elementId = $this->getElementByDealId($id);
        if (!$elementId) {
            return;
        }

        //удаление элемента
        $element = ElementDealrequestTable::query()
            ->where('ID', $elementId)
            ->fetchObject();

        if ($element) {
            $element->delete();
        }
    }
}
