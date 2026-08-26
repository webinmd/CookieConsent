<?php
include_once 'setting.inc.php';

$_lang['cookieconsent'] = 'CookieConsent';
$_lang['cookieconsent_menu_desc'] = 'Manage Cookie Consents';
$_lang['cookieconsent_intro_msg'] = 'You can select multiple items at once using Shift or Ctrl.';

$_lang['cookieconsent_items'] = 'List';
$_lang['cookieconsent_item_id'] = 'Id';
$_lang['cookieconsent_consent_id'] = 'Consent id';
$_lang['cookieconsent_created_at'] = 'Creation Date';
$_lang['cookieconsent_client_ts'] = 'Client timestamp';
$_lang['cookieconsent_banner_version'] = 'Counter Version';
$_lang['cookieconsent_analytics'] = 'Analytics';
$_lang['cookieconsent_marketing'] = 'Marketing';
$_lang['cookieconsent_functional'] = 'Functional';
$_lang['cookieconsent_lang'] = 'Languages';
$_lang['cookieconsent_page'] = 'Page';

$_lang['cookieconsent_settings'] = 'Settings';
$_lang['cookieconsent_intro_settings_msg'] = 'Fast management of component settings. Duplicates native MODX settings but allows editing in one place.';
$_lang['cookieconsent_save'] = 'Save';
$_lang['cookieconsent_saved'] = 'Changes saved';

$_lang['cookieconsent_enable'] = 'Enable Component';
$_lang['cookieconsent_analytics_code'] = 'Analytics Code';
$_lang['cookieconsent_marketing_code'] = 'Marketing Code';
$_lang['cookieconsent_functional_code'] = 'Functional Code';
$_lang['cookieconsent_ga_id'] = 'Google Analytics ID';
$_lang['cookieconsent_version'] = 'Version';
$_lang['cookieconsent_links'] = 'Links';
$_lang['cookieconsent_links_desc'] = 'Links to the privacy policy and cookie policy for different languages';
$_lang['cookieconsent_links_key'] = 'Language';
$_lang['cookieconsent_links_value'] = 'Resource ID for the cookie policy';
$_lang['cookieconsent_links_add'] = 'Add';
$_lang['cookieconsent_links_remove'] = 'Remove';
$_lang['cookieconsent_links_select_row'] = 'Select a row to remove';

$_lang['cookieconsent_item_create'] = 'Create Consent';
$_lang['cookieconsent_item_update'] = 'Update Consent';
$_lang['cookieconsent_item_remove'] = 'Remove Consent';
$_lang['cookieconsent_items_remove'] = 'Remove Consents';
$_lang['cookieconsent_item_remove_confirm'] = 'Are you sure you want to remove this consent?';
$_lang['cookieconsent_items_remove_confirm'] = 'Are you sure you want to remove these consents?';
$_lang['cookieconsent_item_active'] = 'Active';

$_lang['cookieconsent_item_err_name'] = 'You must specify a cookie name.';
$_lang['cookieconsent_item_err_ae'] = 'A cookie with this name already exists.';
$_lang['cookieconsent_item_err_nf'] = 'Cookie not found.';
$_lang['cookieconsent_item_err_ns'] = 'Cookie not specified.';
$_lang['cookieconsent_item_err_remove'] = 'Error occurred while removing cookie.';
$_lang['cookieconsent_item_err_save'] = 'Error occurred while saving cookie.';
$_lang['cookieconsent_err_register_globals'] = 'Error on send request';
$_lang['cookieconsent_err_unknown'] = 'Unknown error';

$_lang['cookieconsent_grid_search'] = 'Search';
$_lang['cookieconsent_grid_actions'] = 'Actions'; 

$_lang['cookieconsent_chunk_title'] = 'We use cookies';
$_lang['cookieconsent_chunk_description'] = 'Strictly necessary — for the website to function, analytics and marketing — only with your consent. More information — in the <a class="cc-link" href="[[+policy_url]]">Cookie Policy</a>.';
$_lang['cookieconsent_chunk_description_bf'] = 'This website uses both first- and third-party cookies and tracking technologies, and may, with the user’s consent, use marketing and profiling cookies, including of third parties, in order to: personalise the sending of information and advertising communications reflecting the interests expressed by the user while using and browsing the Internet; analyse and monitor user behaviour; allow the user to communicate and interact via social networks. By clicking on the "CONTINUE WITHOUT ACCEPTING" button, the user does not consent to the use of cookies requiring consent, maintaining the default settings (only technical cookies active). By clicking instead on the "ACCEPT ALL" button, the user consents to the use of all non-technical cookies, including marketing, profiling and social cookies. Consent is optional and can be withdrawn at any time. If the user wishes to manage their preferences, they can click on the "PERSONALISE COOKIE CHOICES" button. To learn more about the cookies we use, see the <a class="cc-link" href="[[+policy_url]]">Cookie Policy</a>';
$_lang['cookieconsent_chunk_btn_accept_all'] = 'Accept All';
$_lang['cookieconsent_chunk_btn_reject_all'] = 'Continue without accepting';
$_lang['cookieconsent_chunk_btn_settings'] = 'Settings';
$_lang['cookieconsent_chunk_btn_save_settings'] = 'Save Settings';
$_lang['cookieconsent_chunk_btn_refuse_all'] = 'Refuse all';

$_lang['cookieconsent_chunk_modal_title'] = 'Cookie Settings';
$_lang['cookieconsent_chunk_modal_intro'] = 'You can change your selection at any time through the "Cookie Settings" link in the footer of the site.';
$_lang['cookieconsent_chunk_modal_intro_bf'] = 'The websit uses different types of cookies, each of which has its own specific function. This section allows you to change the cookie settings for this website. Once you have chosen the settings desired, you must click the "SAVE MY SETTINGS" button. To accept all cookies, click "ACCEPT ALL". To reject all cookies (except technical cookies), click "REFUSE ALL".';
$_lang['cookieconsent_chunk_modal_active_always'] = 'Always Active';
$_lang['cookieconsent_chunk_cat0_title'] = 'Strictly Necessary';
$_lang['cookieconsent_chunk_cat0_description'] = 'Session, language, security. Work without consent.';
$_lang['cookieconsent_chunk_cat1_title'] = 'Analytics';
$_lang['cookieconsent_chunk_cat1_description'] = 'Google Analytics 4 — statistics on visits and behavior on the site';
$_lang['cookieconsent_chunk_cat2_title'] = 'Marketing';
$_lang['cookieconsent_chunk_cat2_description'] = 'Google Ads, Meta, TikTok — remarketing and ad measurement';
$_lang['cookieconsent_chunk_cat3_title'] = 'Functional';
$_lang['cookieconsent_chunk_cat3_description'] = 'Online chat Bitrix24, embedded YouTube videos';