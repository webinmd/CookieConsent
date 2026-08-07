<?php

/** @var modX $modx */
switch ($modx->event->name) {

    case "OnLoadWebDocument": 
 
        $CookieConsent = $modx->getService('cookieconsent', 'cookieconsent', MODX_CORE_PATH . 'components/cookieconsent/model/');

        $codeHeader = $CookieConsent->headerCode(); 
        $modx->regClientStartupHTMLBlock($codeHeader);

        $bottomCode = $CookieConsent->bottomCode();
        $modx->regClientHTMLBlock($bottomCode);
        $CookieConsent->loadJsCss();

        break;
}
