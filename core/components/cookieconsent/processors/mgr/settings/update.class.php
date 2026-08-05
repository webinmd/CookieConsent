<?php

class CookieConsentSettingsUpdateProcessor extends modObjectProcessor
{
    public $objectType = 'CookieConsentItem';
    public $classKey = 'CookieConsentItem';
    public $languageTopics = ['cookieconsent'];


    /**
     * @return array|string
     */
    public function process()
    {
        if (!$this->checkPermissions()) {
            return $this->failure($this->modx->lexicon('access_denied'));
        }

        $settings = [
            'cookieconsent_enable',
            'cookieconsent_analytics_code',
            'cookieconsent_marketing_code',
            'cookieconsent_functional_code',
            'cookieconsent_ga_id',
            'cookieconsent_version',
            'cookieconsent_links'
        ];

        foreach ($settings as $setting) {
            $value = $this->getProperty($setting);
            if ($value === null) {
                return $this->failure($this->modx->lexicon('cookieconsent_err_unknown'));
            }

            $settingObject = $this->modx->getObject('modSystemSetting', $setting);
            if ($settingObject) {
                $settingObject->set('value', $value);
                $settingObject->save();
            } else {
                return $this->failure($this->modx->lexicon('cookieconsent_err_unknown'));
            }
        }

        // Clear cache to ensure the updated settings take effect
        $this->modx->cacheManager->refresh(array('system_settings' => array()));

        return $this->success();
    }
}

return 'CookieConsentSettingsUpdateProcessor';
