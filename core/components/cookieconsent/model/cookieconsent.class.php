<?php

class CookieConsent
{
    /** @var modX $modx */
    public $modx;


    /**
     * @param modX $modx
     * @param array $config
     */
    function __construct(modX &$modx, array $config = [])
    {
        $this->modx = &$modx;
        $corePath = MODX_CORE_PATH . 'components/cookieconsent/';
        $assetsUrl = MODX_ASSETS_URL . 'components/cookieconsent/';

        $this->config = array_merge([
            'corePath' => $corePath,
            'modelPath' => $corePath . 'model/',
            'processorsPath' => $corePath . 'processors/',

            'connectorUrl' => $assetsUrl . 'connector.php',
            'actionUrl' => $assetsUrl . 'action.php',
            'assetsUrl' => $assetsUrl,
            'cssUrl' => $assetsUrl . 'css/',
            'jsUrl' => $assetsUrl . 'js/',
            'tplr' => $this->modx->getOption('tpl', $config, 'cookieconsent.tpl'),
            'frontend_css' => '[[+assetsUrl]]css/web/default.css',
            'frontend_js' => '[[+assetsUrl]]js/web/default.js',

            'cookieconsent_enable' => $this->modx->getOption('cookieconsent_enable', null, false),
            'cookieconsent_analytics_code' => $this->modx->getOption('cookieconsent_analytics_code', null, ''),
            'cookieconsent_marketing_code' => $this->modx->getOption('cookieconsent_marketing_code', null, ''),
            'cookieconsent_functional_code' => $this->modx->getOption('cookieconsent_functional_code', null, ''),
            'cookieconsent_ga_id' => $this->modx->getOption('cookieconsent_ga_id', null, ''),
            'cookieconsent_version' => $this->modx->getOption('cookieconsent_version', null, ''),
            'cookieconsent_links' => $this->modx->getOption('cookieconsent_links', null, ''),
        ], $config);

        $this->modx->addPackage('cookieconsent', $this->config['modelPath']);
        $this->modx->lexicon->load('cookieconsent:default');

    }


    /**
     * Adds frontend CSS and JS files to the page, if they are defined in the component's settings.
     *
     * @return bool
     */

    public function loadJsCss()
    {

        $config_js =  [
            'actionUrl' => $this->config['actionUrl'],
        ];

        $this->modx->regClientStartupScript(
            '<script type="text/javascript">if (typeof CookieConsentConfig == "undefined")  {CookieConsentConfig=' . json_encode($config_js) . ';}</script>',
            true
        );

        if ($css = trim($this->config['frontend_css'])) {
            if (preg_match('/\.css/i', $css)) {
                $this->modx->regClientCSS(str_replace('[[+assetsUrl]]', $this->config['assetsUrl'], $css));
            }
        }
        if ($js = trim($this->config['frontend_js'])) {
            if (preg_match('/\.js/i', $js)) {
                $this->modx->regClientScript(str_replace('[[+assetsUrl]]', $this->config['assetsUrl'], $js));
            }
        }

        $this->modx->log(1,'JS  --- '.print_r($js, 1)); 
        $this->modx->log(1,'CSS  --- '.print_r($css, 1)); 

        return true;
    }

}
