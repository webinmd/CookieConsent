CookieConsent.page.Home = function (config) {
    config = config || {};
    Ext.applyIf(config, {
        components: [{
            xtype: 'cookieconsent-panel-home',
            renderTo: 'cookieconsent-panel-home-div'
        }]
    });
    CookieConsent.page.Home.superclass.constructor.call(this, config);
};
Ext.extend(CookieConsent.page.Home, MODx.Component);
Ext.reg('cookieconsent-page-home', CookieConsent.page.Home);