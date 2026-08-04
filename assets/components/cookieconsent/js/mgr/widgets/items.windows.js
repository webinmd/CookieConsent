CookieConsent.window.CreateItem = function (config) {
    config = config || {};
    if (!config.id) {
        config.id = 'memoji-item-window-create';
    }
    Ext.applyIf(config, {
        title: _('memoji_item_create'),
        width: 550,
        autoHeight: true,
        url: CookieConsent.config.connector_url,
        action: 'mgr/item/create',
        fields: this.getFields(config),
        keys: [{
            key: Ext.EventObject.ENTER, shift: true, fn: function () {
                this.submit()
            }, scope: this
        }]
    });
    CookieConsent.window.CreateItem.superclass.constructor.call(this, config);
};
Ext.extend(CookieConsent.window.CreateItem, MODx.Window, {

    getFields: function (config) {
        return [{
            xtype: 'textfield',
            fieldLabel: _('memoji_item_name'),
            name: 'name',
            id: config.id + '-name',
            anchor: '99%',
            allowBlank: false,
        }, {
            xtype: 'modx-combo-browser',
            fieldLabel: _('memoji_item_icon'),
            name: 'icon',
            id: config.id + '-icon',
            anchor: '99%',
            allowBlank: false,
        }, {
            xtype: 'numberfield',
            fieldLabel: _('memoji_item_position'),
            name: 'position',
            id: config.id + '-position',
            anchor: '99%',
        }, {
            xtype: 'xcheckbox',
            boxLabel: _('memoji_item_active'),
            name: 'active',
            id: config.id + '-active',
            checked: true,
        }];
    },

    loadDropZones: function () {
    }

});
Ext.reg('memoji-item-window-create', CookieConsent.window.CreateItem);


CookieConsent.window.UpdateItem = function (config) {
    config = config || {};
    if (!config.id) {
        config.id = 'memoji-item-window-update';
    }
    Ext.applyIf(config, {
        title: _('memoji_item_update'),
        width: 550,
        autoHeight: true,
        url: mEmoji.config.connector_url,
        action: 'mgr/item/update',
        fields: this.getFields(config),
        keys: [{
            key: Ext.EventObject.ENTER, shift: true, fn: function () {
                this.submit()
            }, scope: this
        }]
    });
    CookieConsent.window.UpdateItem.superclass.constructor.call(this, config);
};
Ext.extend(CookieConsent.window.UpdateItem, MODx.Window, {

    getFields: function (config) {
        return [{
            xtype: 'hidden',
            name: 'id',
            id: config.id + '-id',
        }, {
            xtype: 'textfield',
            fieldLabel: _('memoji_item_name'),
            name: 'name',
            id: config.id + '-name',
            anchor: '99%',
            allowBlank: false,
        }, {
            xtype: 'modx-combo-browser',
            fieldLabel: _('memoji_item_icon'),
            name: 'icon',
            id: config.id + '-icon',
            anchor: '99%'
        }, {
            xtype: 'numberfield',
            fieldLabel: _('memoji_item_position'),
            name: 'position',
            id: config.id + '-position',
            anchor: '99%'
        }, {
            xtype: 'xcheckbox',
            boxLabel: _('memoji_item_active'),
            name: 'active',
            id: config.id + '-active',
        }];
    },

    loadDropZones: function () {
    }

});
Ext.reg('memoji-item-window-update', CookieConsent.window.UpdateItem);