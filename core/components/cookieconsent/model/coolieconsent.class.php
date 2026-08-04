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
        ], $config);

        $this->modx->addPackage('CookieConsent', $this->config['modelPath']);
        $this->modx->lexicon->load('CookieConsent:default');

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

        return true;
    }

}
