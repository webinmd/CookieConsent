<?php

/** @var modX $modx */
switch ($modx->event->name) {

    case "OnLoadWebDocument":

      $modx->log(1,'Start cookie  ++ '); 
 
        $CookieConsent = $modx->getService('cookieconsent', 'cookieconsent', MODX_CORE_PATH . 'components/cookieconsent/model/');
          
      //  $modx->regClientHTMLBlock($CookieConsent->getScripts());
        $CookieConsent->loadJsCss();

        break;
}
 