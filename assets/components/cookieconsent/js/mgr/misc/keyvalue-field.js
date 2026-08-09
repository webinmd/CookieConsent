/**
 * Кастомное поле "ключ-значение", хранящее данные в виде JSON-строки формата:
 * [{"ro":5,"ru":8}]
 * т.е. единственный объект-карта "ключ":число, обёрнутый в массив из 1 элемента.
 *
 * Ведёт себя как обычное ExtJS-поле: getValue() / setValue(),
 * поэтому его можно подставлять вместо textfield и использовать
 * через Ext.getCmp(id).getValue() как раньше.
 */

CookieConsent.form.KeyValueField = function (config) {
    config = config || {};

    this.name = config.name;

    // хранимый формат: [{"ro":5,"ru":8}] - один объект-карта "ключ":число в массиве из 1 элемента
    var initialData = CookieConsent.form.KeyValueField.parseValue(config.value);

    this.store = new Ext.data.JsonStore({
        fields: ['key', { name: 'value', type: 'int' }],
        data: initialData
    });

    var me = this;

    this.grid = new Ext.grid.EditorGridPanel({
        store: this.store,
        clicksToEdit: 1,
        stripeRows: true,
        autoHeight: true,
        anchor: '100%',
        columns: [
            {
                header: _('cookieconsent_links_key') || 'Lang',
                dataIndex: 'key',
                width: 150,
                editor: new Ext.form.TextField({ allowBlank: false })
            },
            {
                header: _('cookieconsent_links_value') || 'ID',
                dataIndex: 'value',
                width: 250,
                editor: new Ext.form.NumberField({ allowBlank: false, allowDecimals: false })
            }
        ],
        sm: new Ext.grid.RowSelectionModel({ singleSelect: true }),
        tbar: [
            {
                text: '<i class="icon icon-add"></i> ' + _('cookieconsent_links_add') || 'Add',
                iconCls: 'x-btn-small',
                cls: 'primary-button',
                handler: function () {
                    var RecordType = me.store.recordType;
                    var rec = new RecordType({ key: '', value: '' });
                    me.store.insert(0, rec);
                    me.grid.getView().refresh();
                    me.grid.startEditing(0, 0);
                }
            },
            '-',
            {
                text: '<i class="icon icon-remove"></i> ' +_('cookieconsent_links_remove') || 'Remove',
                iconCls: 'x-btn-small',
                handler: function () {
                    var sel = me.grid.getSelectionModel().getSelected();
                    if (sel) {
                        me.store.remove(sel);
                    } else {
                        MODx.msg.alert('Info', _('cookieconsent_links_select_row') || 'Select a row to remove');
                    }
                }
            }
        ]
    });

    Ext.apply(config, {
        layout: 'form',
        border: false,
        labelAlign: 'top',
        items: [this.grid]
    });

    CookieConsent.form.KeyValueField.superclass.constructor.call(this, config);
};

Ext.extend(CookieConsent.form.KeyValueField, Ext.Panel, {

    // возвращает JSON-строку вида [{"ro":5,"ru":8}]
    getValue: function () {
        var obj = {};
        this.store.each(function (rec) {
            var key = rec.get('key');
            if (key === '' || key === null || key === undefined) {
                return; // пропускаем строки без ключа
            }
            var raw = rec.get('value');
            var num = parseInt(raw, 10);
            obj[key] = isNaN(num) ? raw : num;
        });
        return Ext.encode([obj]);
    },

    // принимает JSON-строку формата [{"ro":5,"ru":8}] или сразу массив/объект
    setValue: function (v) {
        var data = Ext.isString(v)
            ? CookieConsent.form.KeyValueField.parseValue(v)
            : CookieConsent.form.KeyValueField.parseValue(Ext.encode(v));
        this.store.loadData(data);
    },

    getName: function () {
        return this.name;
    }

});

// статический хелпер: превращает "[{\"ro\":5,\"ru\":8}]" в массив записей грида
// [{key:'ro', value:5}, {key:'ru', value:8}]
CookieConsent.form.KeyValueField.parseValue = function (value) {
    var rows = [];
    if (!value) {
        return rows;
    }

    var parsed = value;
    if (Ext.isString(value)) {
        try {
            parsed = Ext.decode(value);
        } catch (e) {
            return rows;
        }
    }

    if (!Ext.isArray(parsed)) {
        return rows;
    }

    // на случай если объектов в массиве несколько - сливаем их в одну карту
    var map = {};
    Ext.each(parsed, function (item) {
        if (item && Ext.isObject(item) && !Ext.isArray(item)) {
            Ext.iterate(item, function (k, v) {
                map[k] = v;
            });
        }
    });

    for (var k in map) {
        if (map.hasOwnProperty(k)) {
            rows.push({ key: k, value: map[k] });
        }
    }

    return rows;
};

Ext.reg('cookieconsent-kv-field', CookieConsent.form.KeyValueField);