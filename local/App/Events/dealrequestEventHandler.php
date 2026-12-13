<?php

namespace App\Events;

use App\Debug\Log;
use App\Iblock\DealrequestHelper;
use App\Crm\DealHelper;
use App\Models\Lists\DealrequestPropertyValuesTable as DealrequestTable;

class dealrequestEventHandler implements EventHandlerInterface
{
    public function onAfterAdd(array $fields): array
    {
            // получаем данные элемента
            $item = new DealrequestHelper();
            $fieldsForDeal = $item->getElementById($fields['ID']);

            //если сделка ещё не привязана к элементу (чтобы избежать повторного добавления сделки)
            if (!array_key_exists('DEAL_ID',$fields['PROPERTY_VALUES'])) {
                // создаём новую сделку
                $crmItem = new DealHelper();
                $newId = $crmItem->add($fieldsForDeal);

                //записать ID сделки в элемент инфоблока
                if ($newId) {
                    $itemFields = ['DEAL_ID' => $newId];
                    DealrequestTable::update($fields['ID'], $itemFields);
                }
            }

            return $fields; 
    }

    public function onAfterUpdate(array $fields): array
    {
        // получаем данные элемента
        $item = new DealrequestHelper();
        $fieldsForDeal = $item->getElementById($fields['ID']);

        // обновляем сделку
        $crmItem = new DealHelper();
        $crmItem->update($fieldsForDeal);

        return $fields;
    }

    public function onBeforeDelete(int $id): void
    {
        // получаем данные элемента
        $item = new DealrequestHelper();
        $fieldsForDeal = $item->getElementById($id);

        // удаляем сделку
        $crmItem = new DealHelper();
        $crmItem->delete($fieldsForDeal['DEAL_ID']);
    }
}
