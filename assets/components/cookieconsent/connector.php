<?php
if (file_exists(dirname(dirname(dirname(dirname(__FILE__)))) . '/config.core.php')) {
    /** @noinspection PhpIncludeInspection */
    require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/config.core.php';
} else {
    require_once dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/config.core.php';
}
/** @noinspection PhpIncludeInspection */
require_once MODX_CORE_PATH . 'config/' . MODX_CONFIG_KEY . '.inc.php';
/** @noinspection PhpIncludeInspection */
require_once MODX_CONNECTORS_PATH . 'index.php';

/** @var CookieConsent $CookieConsent */
$CookieConsent = $modx->getService('CookieConsent', 'CookieConsent', MODX_CORE_PATH . 'components/cookieconsent/model/');
$modx->lexicon->load('cookieconsent:default');

// handle request
$corePath = $modx->getOption('cookieconsent_core_path', null, $modx->getOption('core_path') . 'components/cookieconsent/');
$path = $modx->getOption('processorsPath', $CookieConsent->config, $corePath . 'processors/');
$modx->getRequest();

/** @var modConnectorRequest $request */
$request = $modx->request;
$request->handleRequest([
    'processors_path' => $path,
    'location' => '',
]);