CookieConsent.grid.Items = function (config) {
    config = config || {};
    if (!config.id) {
        config.id = 'cookieconsent-grid-items';
    }
    Ext.applyIf(config, {
        url: CookieConsent.config.connector_url,
        fields: this.getFields(config),
        columns: this.getColumns(config),
        tbar: this.getTopBar(config),
        sm: new Ext.grid.CheckboxSelectionModel(),
        baseParams: {
            action: 'mgr/item/getlist'
        },
        listeners: {
            rowDblClick: function (grid, rowIndex, e) {
                var row = grid.store.getAt(rowIndex);
                this.updateItem(grid, e, row);
            }
        },
        viewConfig: {
            forceFit: true,
            enableRowBody: true,
            autoFill: true,
            showPreview: true,
            scrollOffset: 0,
            getRowClass: function (rec) {
                return !rec.data.active
                    ? 'cookieconsent-grid-row-disabled'
                    : '';
            }
        },
        paging: true,
        remoteSort: true,
        autoHeight: true,
    });
    CookieConsent.grid.Items.superclass.constructor.call(this, config);

    // Clear selection on grid refresh
    this.store.on('load', function () {
        if (this._getSelectedIds().length) {
            this.getSelectionModel().clearSelections();
        }
    }, this);
};
Ext.extend(CookieConsent.grid.Items, MODx.grid.Grid, {
    windows: {},

    getMenu: function (grid, rowIndex) {
        var ids = this._getSelectedIds();

        var row = grid.getStore().getAt(rowIndex);
        var menu = CookieConsent.utils.getMenu(row.data['actions'], this, ids);

        this.addContextMenuItem(menu);
    },
 
    updateItem: function (btn, e, row) {
        if (typeof(row) != 'undefined') {
            this.menu.record = row.data;
        }
        else if (!this.menu.record) {
            return false;
        }
        var id = this.menu.record.id;

        MODx.Ajax.request({
            url: this.config.url,
            params: {
                action: 'mgr/item/get',
                id: id
            },
            listeners: {
                success: {
                    fn: function (r) {
                        var w = MODx.load({
                            xtype: 'cookieconsent-item-window-update',
                            id: Ext.id(),
                            record: r,
                            listeners: {
                                success: {
                                    fn: function () {
                                        this.refresh();
                                    }, scope: this
                                }
                            }
                        });
                        w.reset();
                        w.setValues(r.object);
                        w.show(e.target);
                    }, scope: this
                }
            }
        });
    },

    removeItem: function () {
        var ids = this._getSelectedIds();
        if (!ids.length) {
            return false;
        }
        MODx.msg.confirm({
            title: ids.length > 1
                ? _('cookieconsent_items_remove')
                : _('cookieconsent_item_remove'),
            text: ids.length > 1
                ? _('cookieconsent_items_remove_confirm')
                : _('cookieconsent_item_remove_confirm'),
            url: this.config.url,
            params: {
                action: 'mgr/item/remove',
                ids: Ext.util.JSON.encode(ids),
            },
            listeners: {
                success: {
                    fn: function () {
                        this.refresh();
                    }, scope: this
                }
            }
        });
        return true;
    },
 
    getFields: function () {
        return ['id', 'consent_id', 'created_at', 'client_ts', 'banner_version', 'analytics', 'marketing', 'functional', 'lang', 'page', 'actions'];
    },

    getColumns: function () {
        return [{
            header: _('cookieconsent_item_id'),
            dataIndex: 'id',
            sortable: true,
            width: 40
        }, {
            header: _('cookieconsent_consent_id'),
            dataIndex: 'consent_id',
            sortable: true,
            width: 70,
        }, {
            header: _('cookieconsent_created_at'),
            dataIndex: 'created_at',
            sortable: true,
            width: 70,
        }, {
            header: _('cookieconsent_client_ts'),
            dataIndex: 'client_ts',
            sortable: true,
            width: 70,
        }, {
            header: _('cookieconsent_banner_version'),
            dataIndex: 'banner_version',
            sortable: true,
            width: 100,
        }, {
            header: _('cookieconsent_analytics'),
            dataIndex: 'analytics',
            renderer: CookieConsent.utils.renderBoolean,
            sortable: true,
            width: 70,
        }, {
            header: _('cookieconsent_marketing'),
            dataIndex: 'marketing',
            renderer: CookieConsent.utils.renderBoolean,
            sortable: true,
            width: 70,
        }, {
            header: _('cookieconsent_functional'),
            dataIndex: 'functional',
            renderer: CookieConsent.utils.renderBoolean,
            sortable: true,
            width: 70,
        }, {
            header: _('cookieconsent_lang'),
            dataIndex: 'lang',
            sortable: true,
            width: 70,
        }, {
            header: _('cookieconsent_page'),
            dataIndex: 'page',
            sortable: true,
            width: 70,
        }, {
            header: _('cookieconsent_grid_actions'),
            dataIndex: 'actions',
            renderer: CookieConsent.utils.renderActions,
            sortable: false,
            width: 70,
            id: 'actions'
        }];
    },

    getTopBar: function () {
        return [];
    },

    onClick: function (e) {
        var elem = e.getTarget();
        if (elem.nodeName == 'BUTTON') {
            var row = this.getSelectionModel().getSelected();
            if (typeof(row) != 'undefined') {
                var action = elem.getAttribute('action');
                if (action == 'showMenu') {
                    var ri = this.getStore().find('id', row.id);
                    return this._showMenu(this, ri, e);
                }
                else if (typeof this[action] === 'function') {
                    this.menu.record = row.data;
                    return this[action](this, e);
                }
            }
        }
        return this.processEvent('click', e);
    },

    _getSelectedIds: function () {
        var ids = [];
        var selected = this.getSelectionModel().getSelections();

        for (var i in selected) {
            if (!selected.hasOwnProperty(i)) {
                continue;
            }
            ids.push(selected[i]['id']);
        }

        return ids;
    },

    _doSearch: function (tf) {
        this.getStore().baseParams.query = tf.getValue();
        this.getBottomToolbar().changePage(1);
    },

    _clearSearch: function () {
        this.getStore().baseParams.query = '';
        this.getBottomToolbar().changePage(1);
    },
});
Ext.reg('cookieconsent-grid-items', CookieConsent.grid.Items);
