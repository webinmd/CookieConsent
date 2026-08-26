<?php
include_once 'setting.inc.php';

$_lang['cookieconsent'] = 'CookieConsent';
$_lang['cookieconsent_menu_desc'] = 'Gestionare consimțe Cookie';
$_lang['cookieconsent_intro_msg'] = 'Puteți selecta mai multe elemente simultan folosind Shift sau Ctrl.';

$_lang['cookieconsent_items'] = 'Lista';
$_lang['cookieconsent_item_id'] = 'Id';
$_lang['cookieconsent_consent_id'] = 'Consent id';
$_lang['cookieconsent_created_at'] = 'Data creării';
$_lang['cookieconsent_client_ts'] = 'Client timestamp';
$_lang['cookieconsent_banner_version'] = 'Versiunea contorului';
$_lang['cookieconsent_analytics'] = 'Analitică';
$_lang['cookieconsent_marketing'] = 'Marketing';
$_lang['cookieconsent_functional'] = 'Funcțional';
$_lang['cookieconsent_lang'] = 'Limbile';
$_lang['cookieconsent_page'] = 'Pagina';

$_lang['cookieconsent_settings'] = 'Setări';
$_lang['cookieconsent_intro_settings_msg'] = 'Gestionare rapidă a setărilor componentului. Duplicatează setările native MODX, dar permite editarea într-un singur loc.';
$_lang['cookieconsent_save'] = 'Salvează';
$_lang['cookieconsent_saved'] = 'Modificările au fost salvate';

$_lang['cookieconsent_enable'] = 'Activează componentul';
$_lang['cookieconsent_analytics_code'] = 'Codul de analiză';
$_lang['cookieconsent_marketing_code'] = 'Codul de marketing';
$_lang['cookieconsent_functional_code'] = 'Codul funcțional';
$_lang['cookieconsent_ga_id'] = 'ID Google Analytics';
$_lang['cookieconsent_version'] = 'Versiunea';
$_lang['cookieconsent_links'] = 'Linkuri';
$_lang['cookieconsent_links_desc'] = 'Linkuri către politica de confidențialitate și cookie pentru diferite limbi';
$_lang['cookieconsent_links_key'] = 'Limba';
$_lang['cookieconsent_links_value'] = 'Id resursa pentru politica cookie';
$_lang['cookieconsent_links_add'] = 'Adaugă';
$_lang['cookieconsent_links_remove'] = 'Șterge';
$_lang['cookieconsent_links_select_row'] = 'Selectați rândul pentru ștergere';

$_lang['cookieconsent_item_create'] = 'Creează consimțământ';
$_lang['cookieconsent_item_update'] = 'Actualizează consimțământul';
$_lang['cookieconsent_item_remove'] = 'Șterge consimțământul';
$_lang['cookieconsent_items_remove'] = 'Șterge consimțamentele';
$_lang['cookieconsent_item_remove_confirm'] = 'Sunteți sigur că doriți să ștergeți acest consimțământ?';
$_lang['cookieconsent_items_remove_confirm'] = 'Sunteți sigur că doriți să ștergeți aceste consimțamente?';
$_lang['cookieconsent_item_active'] = 'Activ';

$_lang['cookieconsent_item_err_name'] = 'Trebuie să specificați un nume pentru cookie.';
$_lang['cookieconsent_item_err_ae'] = 'Cookie с таким именем уже существует.';
$_lang['cookieconsent_item_err_nf'] = 'Cookie не найден.';
$_lang['cookieconsent_item_err_ns'] = 'Cookie не указан.';
$_lang['cookieconsent_item_err_remove'] = 'Ошибка при удалении cookie.';
$_lang['cookieconsent_item_err_save'] = 'Ошибка при сохранении cookie.';
$_lang['cookieconsent_err_register_globals'] = 'Error on send request';
$_lang['cookieconsent_err_unknown'] = 'Неизвестная ошибка';

$_lang['cookieconsent_grid_search'] = 'Поиск';
$_lang['cookieconsent_grid_actions'] = 'Actiuni'; 

$_lang['cookieconsent_chunk_title'] = 'Utilizăm fișiere cookie';
$_lang['cookieconsent_chunk_description'] = 'Necesare — pentru funcționarea site-ului, analitice și marketing — doar cu acordul dumneavoastră. Mai multe informații — în <a class="cc-link" href="[[+policy_url]]">Politica de cookie</a>.';
$_lang['cookieconsent_chunk_description_bf'] = 'Acest site web utilizează atât cookie-uri proprii, cât și terțe, precum și tehnologii de urmărire și poate, cu consimțământul utilizatorului, să utilizeze cookie-uri de marketing și de profilare, inclusiv ale terților, pentru a: personaliza trimiterea de informații și comunicări publicitare care reflectă interesele exprimate de utilizator în timpul utilizării și navigării pe internet; analiza și monitoriza comportamentul utilizatorului; permite utilizatorului să comunice și să interacționeze prin intermediul rețelelor sociale. Făcând clic pe butonul „CONTINUAȚI FĂRĂ ACCEPTARE”, utilizatorul nu își dă consimțământul pentru utilizarea cookie-urilor care necesită consimțământ, menținând setările implicite (sunt active doar cookie-urile tehnice). Făcând clic în schimb pe butonul „ACCEPTĂ TOT”, utilizatorul își dă consimțământul pentru utilizarea tuturor cookie-urilor non-tehnice, inclusiv a cookie-urilor de marketing, de profilare și sociale. Consimțământul este opțional și poate fi retras în orice moment. Dacă utilizatorul dorește să își gestioneze preferințele, poate face clic pe butonul „PERSONALIZAȚI OPȚIUNILE DE COOKIE”. Pentru a afla mai multe despre cookie-urile pe care le utilizăm, consultați <a class="cc-link" href="[[+policy_url]]">Politica privind cookie-urile</a>';
$_lang['cookieconsent_chunk_btn_accept_all'] = 'Acceptă toate';
$_lang['cookieconsent_chunk_btn_reject_all'] = 'Continuă fără a accepta';
$_lang['cookieconsent_chunk_btn_settings'] = 'Setări';
$_lang['cookieconsent_chunk_btn_save_settings'] = 'Salvează selecția';
$_lang['cookieconsent_chunk_btn_refuse_all'] = 'Refuză toate';

$_lang['cookieconsent_chunk_modal_title'] = 'Setări cookie-uri';
$_lang['cookieconsent_chunk_modal_intro'] = 'Vă puteți modifica alegerea în orice moment prin intermediul secțiunii „Setări cookie-uri” din subsolul paginii web.';
$_lang['cookieconsent_chunk_modal_intro_bf'] = 'Site-ul web utilizează diferite tipuri de cookie-uri, fiecare având propria funcție specifică. Această secțiune vă permite să modificați setările cookie-urilor pentru acest site web. După ce ați ales setările dorite, trebuie să faceți clic pe butonul „SALVAȚI SETĂRILE MELE”. Pentru a accepta toate cookie-urile, faceți clic pe „ACCEPTĂ TOT”. Pentru a respinge toate cookie-urile (cu excepția cookie-urilor tehnice), faceți clic pe „REFUZĂ TOT”.';
$_lang['cookieconsent_chunk_modal_active_always'] = 'Întotdeauna activ';
$_lang['cookieconsent_chunk_cat0_title'] = 'Strict necesar';
$_lang['cookieconsent_chunk_cat0_description'] = 'Sesiune, limbă, securitate. Acestea funcționează fără consimțământ.';
$_lang['cookieconsent_chunk_cat1_title'] = 'Analitică';
$_lang['cookieconsent_chunk_cat1_description'] = 'Google Analytics 4 — statistici privind vizitele și comportamentul pe site';
$_lang['cookieconsent_chunk_cat2_title'] = 'Marketing';
$_lang['cookieconsent_chunk_cat2_description'] = 'Google Ads, Meta, TikTok — Remarketing și măsurarea reclamelor';
$_lang['cookieconsent_chunk_cat3_title'] = 'Funcționale';
$_lang['cookieconsent_chunk_cat3_description'] = 'Chat online Bitrix24, videoclipuri YouTube integratee';