<?php
include_once 'setting.inc.php';

$_lang['cookieconsent'] = 'CookieConsent';
$_lang['cookieconsent_menu_desc'] = 'Управление согласиями Cookie';
$_lang['cookieconsent_intro_msg'] = 'Вы можете выделять сразу несколько элементов при помощи Shift или Ctrl.';

$_lang['cookieconsent_items'] = 'Список';
$_lang['cookieconsent_item_id'] = 'Id';
$_lang['cookieconsent_consent_id'] = 'Consent id';
$_lang['cookieconsent_created_at'] = 'Дата создания';
$_lang['cookieconsent_client_ts'] = 'Client timestamp';
$_lang['cookieconsent_banner_version'] = 'Версия счетчиков';
$_lang['cookieconsent_analytics'] = 'Аналитика';
$_lang['cookieconsent_marketing'] = 'Маркетинг';
$_lang['cookieconsent_functional'] = 'Функциональные';
$_lang['cookieconsent_lang'] = 'Языки';
$_lang['cookieconsent_page'] = 'Страница';

$_lang['cookieconsent_settings'] = 'Настройки';
$_lang['cookieconsent_intro_settings_msg'] = 'Быстрое управление системными настройками компонента. Дублирует родные системные настройки MODX, но позволяет их редактировать в одном месте.';
$_lang['cookieconsent_save'] = 'Сохранить';
$_lang['cookieconsent_saved'] = 'Изменения сохранены';

$_lang['cookieconsent_enable'] = 'Включить компонент';
$_lang['cookieconsent_analytics_code'] = 'Код аналитики';
$_lang['cookieconsent_marketing_code'] = 'Код маркетинга';
$_lang['cookieconsent_functional_code'] = 'Код функциональности';
$_lang['cookieconsent_ga_id'] = 'ID Google Analytics (G-XXXXXXX)';
$_lang['cookieconsent_version'] = 'Версия';
$_lang['cookieconsent_links'] = 'Ссылки';
$_lang['cookieconsent_links_desc'] = 'Ссылки на политику конфиденциальности и cookie для разных языков';
$_lang['cookieconsent_links_key'] = 'Язык';
$_lang['cookieconsent_links_value'] = 'Id ресурса на политику cookie';
$_lang['cookieconsent_links_add'] = 'Добавить';
$_lang['cookieconsent_links_remove'] = 'Удалить';
$_lang['cookieconsent_links_select_row'] = 'Выберите строку для удаления';

$_lang['cookieconsent_item_create'] = 'Создать';
$_lang['cookieconsent_item_update'] = 'Изменить';
$_lang['cookieconsent_item_remove'] = 'Удалить';
$_lang['cookieconsent_items_remove'] = 'Удалить ';
$_lang['cookieconsent_item_remove_confirm'] = 'Вы уверены, что хотите удалить эту запись?';
$_lang['cookieconsent_items_remove_confirm'] = 'Вы уверены, что хотите удалить эти записи?';
$_lang['cookieconsent_item_active'] = 'Включено';

$_lang['cookieconsent_item_err_name'] = 'Вы должны указать uuid cookie.';
$_lang['cookieconsent_item_err_ae'] = 'Cookie с таким именем уже существует.';
$_lang['cookieconsent_item_err_nf'] = 'Cookie не найден.';
$_lang['cookieconsent_item_err_ns'] = 'Cookie не указан.';
$_lang['cookieconsent_item_err_remove'] = 'Ошибка при удалении cookie.';
$_lang['cookieconsent_item_err_save'] = 'Ошибка при сохранении cookie.';
$_lang['cookieconsent_err_register_globals'] = 'Error on send request';
$_lang['cookieconsent_err_unknown'] = 'Неизвестная ошибка';

$_lang['cookieconsent_grid_search'] = 'Поиск';
$_lang['cookieconsent_grid_actions'] = 'Действия'; 

$_lang['cookieconsent_chunk_title'] = 'Мы используем файлы cookie';
$_lang['cookieconsent_chunk_description'] = 'Строго необходимые — для работы сайта, аналитические и маркетинговые — только с вашего согласия. Подробнее — в <a class="cc-link" href="[[+policy_url]]">Политике cookie</a>.';
$_lang['cookieconsent_chunk_description_bf'] = 'Этот веб-сайт использует как собственные, так и сторонние файлы cookie и технологии отслеживания, и может, с согласия пользователя, использовать маркетинговые и профилирующие файлы cookie, в том числе сторонних производителей, для того, чтобы: персонализировать отправку информации и рекламных сообщений, отражающих интересы, выраженные пользователем при использовании и просмотре Интернета; анализировать и отслеживать поведение пользователя; предоставлять пользователю возможность общаться и взаимодействовать через социальные сети. Нажав кнопку «ПРОДОЛЖИТЬ БЕЗ ПРИНЯТИЯ», пользователь не соглашается на использование файлов cookie, требующих согласия, сохраняя настройки по умолчанию (активны только технические файлы cookie). Нажав вместо этого кнопку «ПРИНЯТЬ ВСЕ», пользователь соглашается на использование всех нетехнических файлов cookie, включая маркетинговые, профилирующие и социальные файлы cookie. Согласие является необязательным и может быть отозвано в любое время. Если пользователь хочет управлять своими предпочтениями, он может нажать кнопку «ПЕРСОНАЛИЗИРОВАТЬ ВЫБОР ФАЙЛОВ COOKIE». Чтобы узнать больше об используемых нами файлах cookie, ознакомьтесь с <a class="cc-link" href="[[+policy_url]]">Политикой использования файлов cookie</a>';
$_lang['cookieconsent_chunk_btn_accept_all'] = 'Принять все';
$_lang['cookieconsent_chunk_btn_reject_all'] = 'Продолжить не принимая';
$_lang['cookieconsent_chunk_btn_settings'] = 'Настроить';
$_lang['cookieconsent_chunk_btn_save_settings'] = 'Сохранить настройки';
$_lang['cookieconsent_chunk_btn_refuse_all'] = 'Отклонить все';


$_lang['cookieconsent_chunk_modal_title'] = 'Настройки cookie';
$_lang['cookieconsent_chunk_modal_intro'] = 'Выбор можно изменить в любой момент через «Настройки cookie» в подвале сайта.';
$_lang['cookieconsent_chunk_modal_intro_bf'] = 'На сайте используются различные типы файлов cookie, каждый из которых выполняет свою специфическую функцию. В этом разделе вы можете изменить настройки файлов cookie для этого сайта. После выбора желаемых настроек необходимо нажать кнопку «СОХРАНИТЬ НАСТРОЙКИ». Чтобы принять все файлы cookie, нажмите «ПРИНЯТЬ ВСЕ». Чтобы отклонить все файлы cookie (кроме технических файлов cookie), нажмите «ОТКЛОНИТЬ ВСЕ».';
$_lang['cookieconsent_chunk_modal_active_always'] = 'Всегда активны';
$_lang['cookieconsent_chunk_cat0_title'] = 'Строго необходимые';
$_lang['cookieconsent_chunk_cat0_description'] = 'Сессия, язык, безопасность. Работают без согласия.';
$_lang['cookieconsent_chunk_cat1_title'] = 'Аналитика';
$_lang['cookieconsent_chunk_cat1_description'] = 'Google Analytics 4 — статистика посещений и поведение на сайте';
$_lang['cookieconsent_chunk_cat2_title'] = 'Маркетинг';
$_lang['cookieconsent_chunk_cat2_description'] = 'Google Ads, Meta, TikTok — ремаркетинг и измерение рекламы';
$_lang['cookieconsent_chunk_cat3_title'] = 'Функциональные';
$_lang['cookieconsent_chunk_cat3_description'] = 'Онлайн-чат Битрикс24, встроенные видео YouTube';