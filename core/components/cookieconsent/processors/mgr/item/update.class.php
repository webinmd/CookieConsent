<?php

class CookieConsentItemUpdateProcessor extends modObjectUpdateProcessor
{
    public $objectType = 'CookieConsentItem';
    public $classKey = 'CookieConsentItem';
    public $languageTopics = ['cookieconsent'];
    //public $permission = 'save';


    /**
     * We doing special check of permission
     * because of our objects is not an instances of modAccessibleObject
     *
     * @return bool|string
     */
    public function beforeSave()
    {
        if (!$this->checkPermissions()) {
            return $this->modx->lexicon('access_denied');
        }

        return true;
    }


    /**
     * @return bool
     */
    public function beforeSet()
    {
        $id = (int)$this->getProperty('id');
        $consent_id = trim($this->getProperty('consent_id'));
        if (empty($id)) {
            return $this->modx->lexicon('cookieconsent_item_err_ns');
        }

        if (empty($consent_id)) {
            $this->modx->error->addField('consent_id', $this->modx->lexicon('cookieconsent_item_err_consent_id'));
        } elseif ($this->modx->getCount($this->classKey, ['consent_id' => $consent_id, 'id:!=' => $id])) {
            $this->modx->error->addField('consent_id', $this->modx->lexicon('cookieconsent_item_err_ae'));
        }

        return parent::beforeSet();
    }
}

return 'CookieConsentItemUpdateProcessor';
