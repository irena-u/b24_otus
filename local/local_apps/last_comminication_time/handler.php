<?php
require_once(__DIR__ . '/src/crest.php');

// Проверка токена 
$appToken = $_POST['application_token'] ?? '';
print_r($_POST['application_token']);
// $myToken = 'local.6b2a1f10604a48.87919998';
// if ($appToken !== $myToken) {
//     http_response_code(403);
//     die('Forbidden');
// }

// Получаем ID дела
$activityId = $_POST['data']['FIELDS']['ID'] ?? null;
if (!$activityId) {
    die('No activity ID');
}

// Получаем данные дела
$activityResult = CRest::call('crm.activity.get', ['id' => $activityId]);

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

        CRest::call('crm.contact.update', [
            'id' => $contactId,
            'fields' => [
                'UF_CRM_1796908118028' => $currentDateTime
            ]
        ]);
    }
}
