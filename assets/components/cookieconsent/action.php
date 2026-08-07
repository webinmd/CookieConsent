<?php

/** @var modX $modx */
define('MODX_API_MODE', true);
require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/index.php';
$modx->getService('error', 'error.modError');
$modx->setLogLevel(modX::LOG_LEVEL_ERROR);
$modx->setLogTarget('FILE'); 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
 
$raw = file_get_contents('php://input');
if ($raw === false || strlen($raw) > 2048) { http_response_code(400); exit; }
 
$d = json_decode($raw, true);
if (!is_array($d)) { http_response_code(400); exit; }
 
$id = isset($d['id']) ? (string)$d['id'] : '';
if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $id)) {
    http_response_code(400); exit;
}
 
$version = substr(preg_replace('/[^0-9a-z.\-]/i', '', (string)($d['version'] ?? '')), 0, 10);
$lang    = $d['lang'] ?? 'ro';
$page    = substr((string)($d['url'] ?? ''), 0, 255);
$cts     = substr((string)($d['ts'] ?? ''), 0, 32);
 
try {

    $CookieConsent = $modx->getService('cookieconsent', 'cookieconsent', MODX_CORE_PATH . 'components/cookieconsent/model/');
 
    $inputData = [
        'consent_id' => $id,
        'banner_version' => $version,
        'lang' => $lang,
        'page' => $page,
        'client_ts' => $cts,
        'analytics' => !empty($d['analytics']) ? 1 : 0,
        'marketing' => !empty($d['marketing']) ? 1 : 0,
        'functional' => !empty($d['functional']) ? 1 : 0,
    ];


    $otherProps = [
        'processors_path' => $modx->getOption('core_path') . 'components/cookieconsent/processors/'
    ];
    
    $response = $modx->runProcessor('mgr/item/create', $inputData, $otherProps);

} catch (Throwable $e) {
    http_response_code(500); exit; // причину не раскрываем
}

http_response_code(204);
