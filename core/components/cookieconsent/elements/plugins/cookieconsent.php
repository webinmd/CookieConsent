<?php

/** @var modX $modx */
switch ($modx->event->name) {

    case "OnLoadWebDocument": 
        
        $enabled = $modx->getOption('cookieconsent_enable', null, false);
        
        if($enabled && $enabled != 'false') {
     
            $CookieConsent = $modx->getService('cookieconsent', 'cookieconsent', MODX_CORE_PATH . 'components/cookieconsent/model/');
    
            $codeHeader = $CookieConsent->headerCode(); 
            $modx->regClientStartupHTMLBlock($codeHeader);
    
            $bottomCode = $CookieConsent->bottomCode();
            $modx->regClientHTMLBlock($bottomCode);
            $CookieConsent->loadJsCss();
        }

        break;
}