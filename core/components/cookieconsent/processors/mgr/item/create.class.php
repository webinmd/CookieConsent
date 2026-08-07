<?php

class CookieConsentItemCreateProcessor extends modObjectCreateProcessor
{
    public $objectType = 'CookieConsentItem';
    public $classKey = 'CookieConsentItem';
    public $languageTopics = ['cookieconsent'];

     /**
     * @return bool|string
     */
    public function beforeSave()
    {
        
        $this->object->set('created_at', time());

        return parent::beforeSave();
    }
    
}

return 'CookieConsentItemCreateProcessor';