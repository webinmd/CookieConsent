<?php
$xpdo_meta_map['CookieConsentItem'] = [
    'package' => 'cookieconsent',
    'version' => '1.1',
    'table' => 'cookieconsent_items',
    'extends' => 'xPDOSimpleObject',
    'tableMeta' => [
        'engine' => 'InnoDB',
    ],
    'fields' => [
        'consent_id' => '',
        'created_at' => null,
        'client_ts' => '',
        'banner_version' => '',
        'analytics' => 0,
        'marketing' => 0,
        'functional' => 0,
        'lang' => '',
        'page' => '',
    ],
    'fieldMeta' => [
        'consent_id' => [
            'dbtype' => 'varchar',
            'precision' => '100',
            'phptype' => 'string',
            'null' => false,
            'default' => '',
        ],
        'created_at' => [
            'dbtype' => 'datetime',
            'phptype' => 'datetime',
            'null' => true,
        ],
        'client_ts' => [
            'dbtype' => 'varchar',
            'precision' => '190',
            'phptype' => 'string',
            'null' => false,
            'default' => '',
        ],
        'banner_version' => [
            'dbtype' => 'varchar',
            'precision' => '10',
            'phptype' => 'string',
            'null' => false,
            'default' => '',
        ],
        'analytics' => [
            'dbtype' => 'tinyint',
            'precision' => '1',
            'phptype' => 'integer',
            'null' => false,
            'default' => 0,
        ],
        'marketing' => [
            'dbtype' => 'tinyint',
            'precision' => '1',
            'phptype' => 'integer',
            'null' => false,
            'default' => 0,
        ],
        'functional' => [
            'dbtype' => 'tinyint',
            'precision' => '1',
            'phptype' => 'integer',
            'null' => false,
            'default' => 0,
        ],
        'lang' => [
            'dbtype' => 'varchar',
            'precision' => '2',
            'phptype' => 'string',
            'null' => false,
            'default' => '',
        ],
        'page' => [
            'dbtype' => 'varchar',
            'precision' => '190',
            'phptype' => 'string',
            'null' => true,
            'default' => '',
        ],
    ],
    'indexes' => [
        'consent_id' => [
            'alias' => 'consent_id',
            'primary' => false,
            'unique' => false,
            'type' => 'BTREE',
            'columns' => [
                'consent_id' => [
                    'length' => '',
                    'collation' => 'A',
                    'null' => false,
                ],
            ],
        ],
    ],
];