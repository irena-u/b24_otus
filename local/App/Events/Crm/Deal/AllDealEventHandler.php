<?php

namespace App\Events\Crm\Deal;

use App\Events\Crm\Deal\DealEventHandlerInterface;
use Bitrix\Main\Loader;
use App\Iblock\DealrequestHelper;

class AllDealEventHandler implements DealEventHandlerInterface
{
    // public function onBeforeAdd(array &$fields): bool
    // {
    //     return true;
    // }
    public function onAfterAdd(array $fields): void
    {
        $element = new DealrequestHelper();
        $element->add($fields);
    }

    // public function onBeforeUpdate(array &$fields): bool
    // {
    //     return true;
    // }

    public function onAfterUpdate(array $fields): void
    {
        $element = new DealrequestHelper();
        $element->update($fields);
    }

    public function onBeforeDelete(int $id): bool
    {
        $element = new DealrequestHelper();
        $element->delete($id);
        return true;
    }

    // public function onAfterDelete(int $id): void
    // {


    // }
}
