CookieConsent.panel.Settings = function (config) {
    config = config || {};

    Ext.apply(config, {
        baseCls: 'modx-formpanel',
        id: 'cookieconsent-settings-panel', 
        url: CookieConsent.config.connector_url,
        baseParams: {
            action: 'mgr/settings/update'
        },
        items: [{
            layout: 'column',
            border: false,
            items: [{
                columnWidth:.7,
                layout: 'form',
                border: false,
                labelAlign: 'top',
                items: [
                    {
                    xtype:  'xcheckbox', 
                    name: 'cookieconsent_enable',
                    width: 200, 
                    boxLabel: _('cookieconsent_enable'), 
                    id: 'cookieconsent_enable', 
                    checked: CookieConsent.config['cookieconsent_enable'] == 'true'
                }, {
                    xtype: 'textfield', 
                    anchor: '50%',
                    fieldLabel: _('cookieconsent_version'),
                    name: 'cookieconsent_version',
                    id: 'cookieconsent_version',
                    value: CookieConsent.config['cookieconsent_version']
                }, {
                    html:  "<small>"+_('setting_cookieconsent_version_desc')+"</small> <br>"
                },{
                    xtype: 'textfield', 
                    anchor: '50%', 
                    fieldLabel: _('cookieconsent_ga_id'),
                    name: 'cookieconsent_ga_id',
                    id: 'cookieconsent_ga_id',
                    value: CookieConsent.config['cookieconsent_ga_id']
                },{
                    xtype: 'textarea', 
                    anchor: '100%',
                    height: '200px',
                    fieldLabel: _('cookieconsent_analytics_code'),
                    name: 'cookieconsent_analytics_code',
                    id: 'cookieconsent_analytics_code',
                    value: CookieConsent.config['cookieconsent_analytics_code']
                }, {
                    xtype: 'textarea', 
                    anchor: '100%',
                    height: '200px',
                    fieldLabel: _('cookieconsent_marketing_code'),
                    name: 'cookieconsent_marketing_code',
                    id: 'cookieconsent_marketing_code',
                    value: CookieConsent.config['cookieconsent_marketing_code']
                }, {
                    html:  "<small>"+_('setting_cookieconsent_marketing_code_desc')+"</small> <br>"
                },{
                    xtype: 'textarea', 
                    anchor: '100%',
                    height: '200px',
                    fieldLabel: _('cookieconsent_functional_code'),
                    name: 'cookieconsent_functional_code',
                    id: 'cookieconsent_functional_code',
                    value: CookieConsent.config['cookieconsent_functional_code']
                }, {
                    html:  "<small>"+_('setting_cookieconsent_functional_code_desc')+"</small> <br>"
                }, {
                    xtype: 'cookieconsent-kv-field', 
                    anchor: '100%',
                    fieldLabel: _('cookieconsent_links'),
                    name: 'cookieconsent_links',
                    id: 'cookieconsent_links',
                    value: CookieConsent.config['cookieconsent_links']
                }, {
                    html:  "<small>"+_('cookieconsent_links_desc')+"</small> <br>"
                }, {
                    html: '<hr>', 
                    style: { margin: '20px 0 -20px 0' }
                }, {  
                    layout: 'column',
                    border: false,
                    items: [
                        { 
                            columnWidth:.3,
                            layout: 'form',
                            border: false,
                            labelAlign: 'top',
                            items: [{
                                xtype: 'button',
                                cls: 'primary-button',
                                handler: this.saveSettings,
                                text: _('cookieconsent_save'),
                                style: { margin: '30px 0 0 0' }
                            }]
                        }]
                    }
                    ]
                } 
          
        ]
        }]
    });
    CookieConsent.panel.Settings.superclass.constructor.call(this, config);
};


Ext.extend(CookieConsent.panel.Settings, MODx.Panel,{
    saveSettings: function() {
        var g = Ext.getCmp('cookieconsent-settings-panel');
 
        if (g) {
            
            const settings = [
                'cookieconsent_enable',
                'cookieconsent_analytics_code',
                'cookieconsent_marketing_code',
                'cookieconsent_functional_code',
                'cookieconsent_ga_id',
                'cookieconsent_version',
                'cookieconsent_links'
            ];

            settings.forEach(function (key) {
                const cmp = Ext.getCmp(key);

                if (cmp) {
                    g.baseParams[key] = cmp.getValue();
                } else {
                    console.warn('Component not found:', key);
                }
            });
                
          
            MODx.Ajax.request({ 
                url: CookieConsent.config.connector_url,
                action: 'mgr/settings/update',
                params: g.baseParams,
                listeners: {
                success: {
                    fn: function (r) { 
                        MODx.msg.alert('Info', _('cookieconsent_saved'));                         
                    }, scope: this
                }
                } 
            });
        }
    }
   
});
Ext.reg('cookieconsent-panel-settings', CookieConsent.panel.Settings);