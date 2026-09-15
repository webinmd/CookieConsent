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
        
        $theme = trim($this->modx->getOption('cookieconsent_theme', $config, 'default'));
        $tplr = $this->modx->getOption('cookieconsent_tpl', $config, 'cookieconsent.tpl');
        $css = '[[+assetsUrl]]css/web/default.css';

        if($theme != 'default') {
            $tplr = 'cookieconsent-' . $theme . '.tpl';
            $css = '[[+assetsUrl]]css/web/default-' . $theme . '.css';
        }

        $this->config = array_merge([
            'corePath' => $corePath,
            'modelPath' => $corePath . 'model/',
            'processorsPath' => $corePath . 'processors/',
            'theme' => $theme, // bf

            'connectorUrl' => $assetsUrl . 'connector.php',
            'actionUrl' => $assetsUrl . 'action.php',
            'assetsUrl' => $assetsUrl,
            'cssUrl' => $assetsUrl . 'css/',
            'jsUrl' => $assetsUrl . 'js/',
            'tplr' => $tplr,
            'frontend_css' => $css,
            'frontend_js' => '[[+assetsUrl]]js/web/default.js',
            'cookieconsent_enable' => $this->modx->getOption('cookieconsent_enable', null, false),
            'cookieconsent_analytics_code' => $this->modx->getOption('cookieconsent_analytics_code', null, '', true),
            'cookieconsent_marketing_code' => $this->modx->getOption('cookieconsent_marketing_code', null, '', true),
            'cookieconsent_functional_code' => $this->modx->getOption('cookieconsent_functional_code', null, '', true),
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
                $this->modx->regClientCSS(str_replace('[[+assetsUrl]]', $this->config['assetsUrl'], $css.'?v='.$this->config['cookieconsent_version']));
            }
        }
        if ($js = trim($this->config['frontend_js'])) {
            if (preg_match('/\.js/i', $js)) {
                $this->modx->regClientScript(str_replace('[[+assetsUrl]]', $this->config['assetsUrl'], $js.'?v='.$this->config['cookieconsent_version']));
            }
        }

        return true;
    }


    public function getCodes()
    {
        $codes = [];

        if ($this->config['cookieconsent_enable']) {
            $codes['analytics'] = $this->prepareCode($this->config['cookieconsent_analytics_code']) ?: "";
            $codes['marketing'] = $this->prepareCode($this->config['cookieconsent_marketing_code']) ?: "";
            $codes['functional'] = $this->prepareCode($this->config['cookieconsent_functional_code']) ?: "";
            $codes['ga'] = $this->prepareCode($this->config['cookieconsent_ga_id']) ?: "";
        }
        return $codes;
    }


    public function prepareCode($code = '') 
    {
        // Убираем открывающий и закрывающий теги <script>
        $code = preg_replace('/<script\b[^>]*>/i', '', $code);
        $code = preg_replace('/<\/script\s*>/i', '', $code);

        $code = preg_replace('/\s*([{}])\s*/', ' $1 ', $code);
        // Убираем возможные повторяющиеся пробелы
        $code = preg_replace('/\s+/', ' ', $code);
        return trim($code);
    }


    public function getPolicyLink()
    {
        $link = '';
        if ($this->config['cookieconsent_links']) {
            $linkArray = json_decode($this->config['cookieconsent_links'], true);
            $language = $this->modx->getOption('cultureKey', null, 'ro');

            if (isset($linkArray[0][$language])) {
                $link = $linkArray[0][$language];
            }
            
        }
        return $link;
    }


    public function headerCode()
    {
        $codes = "<script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){ dataLayer.push(arguments); }
            gtag('consent', 'default', { 
            'ad_storage': 'denied',
            'ad_user_data': 'denied',
            'ad_personalization': 'denied',
            'analytics_storage': 'denied',
            'functionality_storage': 'denied',
            'security_storage': 'granted',
            'wait_for_update': 500
             });
            </script>";

        $codes .= "<script type='text/plain' data-cc='analytics' data-src='https://www.googletagmanager.com/gtag/js?id=".$this->config['cookieconsent_ga_id']."'></script>";
        $codes .= "<script>cookieconsent = { 'version': '".$this->config['cookieconsent_version']."' }</script>";
 
        return $codes;
    }


    public function bottomCode()
    {
        $codes = $this->getCodes(); 
        $link = $this->getPolicyLink();
        $bottomCode = $this->modx->getChunk($this->config['tplr'], array_merge($codes, ['policy_url' => $link])); 
        return $bottomCode;
    }


    public function accept($data)
    {
        if (!is_array($data)) {
            return false;
        }

        $otherProps = array(
            'processors_path' => $this->modx->getOption('core_path') . 'components/cookieconsent/processors/'
        );
     
        $response = $this->modx->runProcessor('mgr/item/create', $data, $otherProps);
        return $response->response;
    }

}
