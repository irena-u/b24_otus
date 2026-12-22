<?php
require_once(__DIR__ . '/src/crest.php');

// Регистрация обработчика при установке приложения
$result = CRest::call('event.bind', [
    'event'   => 'ONCRMACTIVITYADD',  
    'handler' => 'https://ct048661.tw1.ru/local/local_apps/last_communication_time/handler.php', // Публично доступный адрес
]);

if (isset($result['error'])) {
    // Логирование ошибки регистрации
    error_log('event.bind failed: ' . $result['error_description']);
}
