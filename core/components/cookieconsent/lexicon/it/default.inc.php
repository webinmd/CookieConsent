<?php
include_once 'setting.inc.php';
 
$_lang['cookieconsent'] = 'CookieConsent';
$_lang['cookieconsent_menu_desc'] = 'Gestisci i consensi ai cookie';
$_lang['cookieconsent_intro_msg'] = 'Puoi selezionare più elementi contemporaneamente usando Shift o Ctrl.';
 
$_lang['cookieconsent_items'] = 'Elenco';
$_lang['cookieconsent_item_id'] = 'Id';
$_lang['cookieconsent_consent_id'] = 'Id consenso';
$_lang['cookieconsent_created_at'] = 'Data di creazione';
$_lang['cookieconsent_client_ts'] = 'Timestamp del client';
$_lang['cookieconsent_banner_version'] = 'Versione del contatore';
$_lang['cookieconsent_analytics'] = 'Analitici';
$_lang['cookieconsent_marketing'] = 'Marketing';
$_lang['cookieconsent_functional'] = 'Funzionali';
$_lang['cookieconsent_lang'] = 'Lingue';
$_lang['cookieconsent_page'] = 'Pagina';
 
$_lang['cookieconsent_settings'] = 'Impostazioni';
$_lang['cookieconsent_intro_settings_msg'] = 'Gestione rapida delle impostazioni del componente. Duplica le impostazioni native di MODX ma consente la modifica in un unico posto.';
$_lang['cookieconsent_save'] = 'Salva';
$_lang['cookieconsent_saved'] = 'Modifiche salvate';
 
$_lang['cookieconsent_enable'] = 'Abilita componente';
$_lang['cookieconsent_analytics_code'] = 'Codice analitico';
$_lang['cookieconsent_marketing_code'] = 'Codice marketing';
$_lang['cookieconsent_functional_code'] = 'Codice funzionale';
$_lang['cookieconsent_ga_id'] = 'ID Google Analytics';
$_lang['cookieconsent_version'] = 'Versione';
$_lang['cookieconsent_links'] = 'Link';
$_lang['cookieconsent_links_desc'] = 'Link all\'informativa sulla privacy e alla cookie policy per le diverse lingue';
$_lang['cookieconsent_links_key'] = 'Lingua';
$_lang['cookieconsent_links_value'] = 'ID risorsa per la cookie policy';
$_lang['cookieconsent_links_add'] = 'Aggiungi';
$_lang['cookieconsent_links_remove'] = 'Rimuovi';
$_lang['cookieconsent_links_select_row'] = 'Seleziona una riga da rimuovere';
 
$_lang['cookieconsent_item_create'] = 'Crea consenso';
$_lang['cookieconsent_item_update'] = 'Aggiorna consenso';
$_lang['cookieconsent_item_remove'] = 'Rimuovi consenso';
$_lang['cookieconsent_items_remove'] = 'Rimuovi consensi';
$_lang['cookieconsent_item_remove_confirm'] = 'Sei sicuro di voler rimuovere questo consenso?';
$_lang['cookieconsent_items_remove_confirm'] = 'Sei sicuro di voler rimuovere questi consensi?';
$_lang['cookieconsent_item_active'] = 'Attivo';
 
$_lang['cookieconsent_item_err_name'] = 'Devi specificare un nome per il cookie.';
$_lang['cookieconsent_item_err_ae'] = 'Esiste già un cookie con questo nome.';
$_lang['cookieconsent_item_err_nf'] = 'Cookie non trovato.';
$_lang['cookieconsent_item_err_ns'] = 'Cookie non specificato.';
$_lang['cookieconsent_item_err_remove'] = 'Si è verificato un errore durante la rimozione del cookie.';
$_lang['cookieconsent_item_err_save'] = 'Si è verificato un errore durante il salvataggio del cookie.';
$_lang['cookieconsent_err_register_globals'] = 'Errore nell\'invio della richiesta';
$_lang['cookieconsent_err_unknown'] = 'Errore sconosciuto';
 
$_lang['cookieconsent_grid_search'] = 'Cerca';
$_lang['cookieconsent_grid_actions'] = 'Azioni';
 
$_lang['cookieconsent_chunk_title'] = 'Utilizziamo i cookie';
$_lang['cookieconsent_chunk_description'] = 'Strettamente necessari — per il funzionamento del sito, analitici e di marketing — solo con il tuo consenso. Maggiori informazioni — nella <a class="cc-link" href="[[+policy_url]]">Cookie Policy</a>.';
$_lang['cookieconsent_chunk_description_bf'] = 'Questo sito web utilizza cookie propri e di terze parti, nonché tecnologie di tracciamento, e può, con il consenso dell\'utente, utilizzare cookie di marketing e profilazione, anche di terze parti, al fine di: personalizzare l\'invio di informazioni e comunicazioni pubblicitarie in base agli interessi espressi dall\'utente durante l\'utilizzo e la navigazione in Internet; analizzare e monitorare il comportamento dell\'utente; consentire all\'utente di comunicare e interagire tramite i social network. Cliccando sul pulsante "CONTINUA SENZA ACCETTARE", l\'utente non acconsente all\'uso dei cookie che richiedono il consenso, mantenendo le impostazioni predefinite (solo i cookie tecnici sono attivi). Cliccando invece sul pulsante "ACCETTA TUTTO", l\'utente acconsente all\'uso di tutti i cookie non tecnici, inclusi quelli di marketing, profilazione e social. Il consenso è facoltativo e può essere revocato in qualsiasi momento. Se l\'utente desidera gestire le proprie preferenze, può fare clic sul pulsante "PERSONALIZZA LE SCELTE SUI COOKIE". Per saperne di più sui cookie che utilizziamo, consulta la <a class="cc-link" href="[[+policy_url]]">Cookie Policy</a>';
$_lang['cookieconsent_chunk_btn_accept_all'] = 'Accetta tutto';
$_lang['cookieconsent_chunk_btn_reject_all'] = 'Continua senza accettare';
$_lang['cookieconsent_chunk_btn_settings'] = 'Impostazioni';
$_lang['cookieconsent_chunk_btn_save_settings'] = 'Salva impostazioni';
$_lang['cookieconsent_chunk_btn_refuse_all'] = 'Rifiuta tutto';
 
$_lang['cookieconsent_chunk_modal_title'] = 'Impostazioni cookie';
$_lang['cookieconsent_chunk_modal_intro'] = 'Puoi modificare la tua selezione in qualsiasi momento tramite il link "Impostazioni cookie" nel footer del sito.';
$_lang['cookieconsent_chunk_modal_intro_bf'] = 'Il sito utilizza diversi tipi di cookie, ciascuno con una propria funzione specifica. Questa sezione ti consente di modificare le impostazioni dei cookie per questo sito web. Una volta scelte le impostazioni desiderate, devi fare clic sul pulsante "SALVA LE MIE IMPOSTAZIONI". Per accettare tutti i cookie, clicca su "ACCETTA TUTTO". Per rifiutare tutti i cookie (ad eccezione di quelli tecnici), clicca su "RIFIUTA TUTTO".';
$_lang['cookieconsent_chunk_modal_active_always'] = 'Sempre attivo';
$_lang['cookieconsent_chunk_cat0_title'] = 'Strettamente necessari';
$_lang['cookieconsent_chunk_cat0_description'] = 'Sessione, lingua, sicurezza. Funzionano senza consenso.';
$_lang['cookieconsent_chunk_cat1_title'] = 'Analitici';
$_lang['cookieconsent_chunk_cat1_description'] = 'Google Analytics 4 — statistiche su visite e comportamento sul sito';
$_lang['cookieconsent_chunk_cat2_title'] = 'Marketing';
$_lang['cookieconsent_chunk_cat2_description'] = 'Google Ads, Meta, TikTok — remarketing e misurazione degli annunci';
$_lang['cookieconsent_chunk_cat3_title'] = 'Funzionali';
$_lang['cookieconsent_chunk_cat3_description'] = 'Chats online, video YouTube incorporati';
 