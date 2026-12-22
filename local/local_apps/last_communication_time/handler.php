<?php
require_once(__DIR__ . '/src/crest.php');

// Получаем ID дела
$activityId = $_POST['data']['FIELDS']['ID'] ?? null;
if (!$activityId) {
    die('No activity ID');
}

// Получаем данные дела
$activityResult = CRest::call('crm.activity.get', ['id' => $activityId]);
CRest::setLog(['activityId' => $activityId, 'activityResult' => $activityResult], 'activityGet');

if (!empty($activityResult['result'])) {
    $ownerTypeId = $activityResult['result']['OWNER_TYPE_ID'];
    $ownerId = $activityResult['result']['OWNER_ID'];
    $contactId = null;

    // Дело привязано к контакту
    if ($ownerTypeId == 3) {
        $contactId = $ownerId;
    }

    // Обновляем пользовательское поле контакта
    if ($contactId) {
        $currentDateTime = date('Y-m-d\TH:i:sP');

        $updateResult = CRest::call('crm.contact.update', [
            'id' => $contactId,
            'fields' => [
                'UF_CRM_1796908118028' => $currentDateTime
            ]
        ]);
        CRest::setLog(['contactId' => $contactId, 'updateResult' => $updateResult], 'contactUpdate');
    }
}
