var CookieConsent = function (config) {
    config = config || {};
    CookieConsent.superclass.constructor.call(this, config);
};
Ext.extend(CookieConsent, Ext.Component, {
    page: {}, window: {}, grid: {}, tree: {}, panel: {}, combo: {}, config: {}, view: {}, utils: {}, form: {}
});
Ext.reg('CookieConsent', CookieConsent);

CookieConsent = new CookieConsent();