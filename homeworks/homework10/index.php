<?

use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>
<?php
$APPLICATION->SetTitle("ДЗ #10: Обработка событий");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');


?>
<h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

<h4 class="mb-3">Пояснительная записка</h4>
<div>
    <ul>
        <li>Создала фабрику событий для обработки сделок и инфоблоков</li>
        <li>Написала обработчики для событий. Столкнулась с созданием дубля сделки, добавила проверку перед созданием</li>
        <li>Написала вспомогательные методы для работы со сделками и инфоблоками</li>
    </ul>
</div>
<br>
<br>
<hr>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-success text-white">
            Файлы проекта
        </div>
        <ul class="list-group list-group-flush">

            <li class="list-group-item list-group-item-action">
                <a href="/services/lists/25/view/0/?list_section_id="
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Ссылка на ИБ Заявки
                </span>
                    <span class="badge bg-primary">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/crm/deal/category/0/"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Сделки
                </span>
                    <span class="badge bg-warning">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/fileman_file_view.php?path=%2Flocal%2FApp%2FEvents%2FCrm%2FDeal%2FAllDealEventHandler.php&site=s1&lang=ru"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Файл с используемыми событиями Сделки: OnAfterCrmDealAdd - onAfterAdd, OnAfterCrmDealUpdate - onAfterUpdate, OnBeforeCrmDealDelete - onBeforeDelete
                </span>
                    <span class="badge bg-warning">
                    файл в админке
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/fileman_file_view.php?path=%2Flocal%2FApp%2FEvents%2FdealrequestEventHandler.php&site=s1&lang=ru"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Файл с используемыми событиями Заявки: OnAfterIblockElementAdd - onAfterAdd, OnAfterIblockElementUpdate - onAfterUpdate, OnBeforeIBlockElementDelete - onBeforeDelete
                </span>
                    <span class="badge bg-warning">
                    файл в админке
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/fileman_file_view.php?path=/local/App/Debug/Log.php"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Ссылки на просмотр кода основных файлов ДЗ (связь таблиц, ORM, классы  и т.д.)
                </span>
                    <span class="badge bg-warning">
                    файл в админке
                </span>
                </a>
            </li>
        </ul>
    </div>


<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>