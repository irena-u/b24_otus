<?php
require_once (__DIR__.'/crest.php');

$result = CRest::installApp();

// Привязываем обработчик события сразу при установке приложения (ONAPPINSTALL),
// когда CRest::installApp() уже сохранил токены в settings.json
if (
    !empty($result['install'])
    && ($_REQUEST['event'] ?? '') === 'ONAPPINSTALL'
) {
    $bindResult = CRest::call('event.bind', [
        'event'   => 'ONCRMACTIVITYADD',
        'handler' => 'https://ct048661.tw1.ru/local/local_apps/last_communication_time/handler.php',
    ]);
    CRest::setLog(['bindResult' => $bindResult], 'eventBind');
}

if($result['rest_only'] === false):?>
	<head>
		<script src="//api.bitrix24.com/api/v1/"></script>
		<?php if($result['install'] == true):?>
			<script>
				BX24.init(function(){
					BX24.installFinish();
				});
			</script>
		<?php endif;?>
	</head>
	<body>
		<?php if($result['install'] == true):?>
			installation has been finished
		<?php else:?>
			installation error
		<?php endif;?>
	</body>
<?php endif;