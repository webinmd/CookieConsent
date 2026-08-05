CookieConsent.panel.Home = function (config) {
    config = config || {};
    Ext.apply(config, {
        baseCls: 'modx-formpanel',
        layout: 'anchor', 
        hideMode: 'offsets',
        items: [{
            html: '<h2>' + _('cookieconsent') + '</h2>',
            cls: '',
            style: {margin: '15px 0'}
        }, {
            xtype: 'modx-tabs',
            defaults: {border: false, autoHeight: true},
            border: true,
            hideMode: 'offsets',
            items: [{
                    title: _('cookieconsent_items'),
                    layout: 'anchor',
                    items: [{
                        html: _('cookieconsent_intro_msg'),
                        cls: 'panel-desc',
                    }, {
                        xtype: 'cookieconsent-grid-items',
                        cls: 'main-wrapper',
                    }]
                }, {
                    title: _('cookieconsent_settings'),
                    layout: 'anchor',
                    items: [{
                        html: _('cookieconsent_intro_settings_msg'),
                        cls: 'panel-desc',
                    }, {
                        xtype: 'cookieconsent-panel-settings',
                        cls: 'main-wrapper',
                    }]
                }
            ]
        }]
    });
    CookieConsent.panel.Home.superclass.constructor.call(this, config);
};
Ext.extend(CookieConsent.panel.Home, MODx.Panel);
Ext.reg('cookieconsent-panel-home', CookieConsent.panel.Home);
