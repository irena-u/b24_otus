<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Bizproc\Activity\BaseActivity;
use Bitrix\Bizproc\FieldType;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Localization\Loc;
use Bitrix\Bizproc\Activity\PropertiesDialog;
use Bitrix\Main\Config\Configuration;

class CBPSearchByInnActivity extends BaseActivity
{
    // protected static $requiredModules = ["crm"];

    /**
     * @see parent::_construct()
     * @param $name string Activity name
     */
    public function __construct($name)
    {
        parent::__construct($name);

        $this->arProperties = [
            'Inn' => '',

            // return
            'Text' => null,
            'CompanyIds' => null,
        ];

        $this->SetPropertiesTypes([
            'Text' => ['Type' => FieldType::STRING],
            'CompanyIds' => ['Type' => FieldType::STRING],
        ]);
    }

    /**
     * Return activity file path
     * @return string
     */
    protected static function getFileName(): string
    {
        return __FILE__;
    }

    /**
     * @return ErrorCollection
     */
    protected function internalExecute(): ErrorCollection
    {
        $errors = parent::internalExecute();
        $arCompanies = [];

        $arCompanies = $this->getCompanyDataByInn($this->Inn);

        if (empty($arCompanies)) {
            $errors->add([new \Bitrix\Main\Error(Loc::GetMessage('COMPANY_EMPTY'))]);
            return $errors;
        }

        $names = [];
        $crmCompanyIds = [];
        foreach ($arCompanies as $item) {
            if (!empty($item['value'])) {
                $names[] = $item['value'];

                //проверяем существование этих компаний
                $companyId = $this->getCrmCompanyByName($item['value']);

                //если компании не существует, то надо её создать
                if (!$companyId) {
                    $fields = [
                        "TITLE" => $item['value'],
                        "OPENED" => "Y",
                        "COMPANY_TYPE" => "CUSTOMER",
                        "ASSIGNED_BY_ID" => 1,
                    ];
                    $companyId = $this->createCompany($fields);
                }
                $crmCompanyIds[] = $companyId;
            }
        }

        //собираем названия компаний в строку
        $this->preparedProperties['Text'] = implode(',', $names);
        //собираем id компаний в строку
        $this->preparedProperties['CompanyIds'] = implode(',', $crmCompanyIds);

        //$this->log($this->preparedProperties['Text']);
        //$this->log($this->preparedProperties['CompanyIds']);

        return $errors;
    }

    /**
     * Получает названия компаний по ИНН через Dadata.
     *
     * @param string $inn
     * @return array Данные компании в виде массива
     */
    protected function getCompanyDataByInn(string $inn): array
    {
        $arResult = [];
        $config = Configuration::getInstance();
        $dadataConfig = $config->get('dadata');

        $token  = $dadataConfig['token']  ?? '';
        $secret = $dadataConfig['secret'] ?? '';

        if ($token === '') {
            $this->log('Dadata: не задан token');
            return null;
        }

        try {
            $dadata = new \Dadata\DadataClient($token, $secret);
            $response = $dadata->suggest('party', $inn, 5);
        } catch (\Throwable $e) {
            $this->log('Dadata error: ' . $e->getMessage());
            return null;
        }

        if (empty($response) || !is_array($response)) {
            return null;
        }

        foreach ($response as $i => $item) {
            $arResult[] = $item;
        }

        return $arResult;
    }

    /**
     * Поиск по названию компании в CRM
     *
     * @param string $name Название компании
     * @return integer возвращает ID компании
     */
    protected function getCrmCompanyByName(string $name): int
    {
        $res = 0;
        if ($name === '') {
            $this->log('CRM Company: не задано название');
            return 0;
        }

        \Bitrix\Main\Loader::includeModule('crm');
        $factory = \Bitrix\Crm\Service\Container::getInstance()->getFactory(\CCrmOwnerType::Company);

        $item = $factory->getItems([
        "filter" => [
            "TITLE" => $name
            ],
            "select" => ["ID"],
            'order' => ['ID' => 'ASC'],
            'limit' => 1,
            'offset' => 0
        ]);

        if (!empty($item)) {
            foreach ($item as $arItem) {
                $res = $arItem['ID'];
            }
        }

        return $res;
    }

    /**
     * Метод для создания компании
     *
     * @param array $fields
     * @return integer возвращает ID компании
     */
    protected function createCompany(array $fields): int
    {
        $companyId = 0;
        \Bitrix\Main\Loader::includeModule('crm');

        $context = new \Bitrix\Crm\Service\Context();
        $context->setUserId(1);

        try {
            $factory = \Bitrix\Crm\Service\Container::getInstance()->getFactory(\CCrmOwnerType::Company);
            $item = $factory->createItem($fields);
            $operation = $factory->getAddOperation($item, $context);

            $res = $operation->launch();

            if ($res->isSuccess()) {
                $companyId = $res->getId();
            }
        } catch (\Throwable $e) {
            $this->log('create company error: ' . $e->getMessage());
            return 0;
        }

        return $companyId;
    }


    /**
     * @param PropertiesDialog|null $dialog
     * @return array[]
     */
    public static function getPropertiesDialogMap(?PropertiesDialog $dialog = null): array
    {
        $map = [
            'Inn' => [
                'Name' => Loc::getMessage('SEARCHBYINN_ACTIVITY_FIELD_SUBJECT'),
                'FieldName' => 'inn',
                'Type' => FieldType::STRING,
                'Required' => true,
                'Options' => [],
            ],
        ];
        return $map;
    }




}
