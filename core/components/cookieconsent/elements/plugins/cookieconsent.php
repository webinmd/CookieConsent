<?php

/** @var modX $modx */
switch ($modx->event->name) {

    case "OnWebPagePrerender":

        $CookieConsent = $modx->getService('CookieConsent', 'CookieConsent', MODX_CORE_PATH . 'components/cookieconsent/model/', []);
          
      //  $modx->regClientHTMLBlock($CookieConsent->getScripts());
        $CookieConsent->loadJsCss();

        break;
}
 