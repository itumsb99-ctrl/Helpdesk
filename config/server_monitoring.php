<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Hospital server monitoring targets
    |--------------------------------------------------------------------------
    |
    | Availability checks remain separate from resource exporters. TERA does
    | not have an exporter because administrative access is not available.
    |
    */

    'targets' => [
        [
            'name' => 'TERA',
            'ip' => '192.168.12.110',
            'type' => 'http',
            'url' => 'http://192.168.12.110/tera8',
            'service' => 'Aplikasi TERA',
        ],
        [
            'name' => 'INACBG',
            'ip' => '192.168.12.30',
            'type' => 'http',
            'url' => 'http://192.168.12.30/E-klaim',
            'service' => 'Aplikasi E-Klaim',
        ],
        [
            'name' => 'TILAKA',
            'ip' => '192.168.12.201',
            'type' => 'tcp',
            'port' => 10000,
            'service' => 'Webmin',
        ],
        [
            'name' => 'AMATI',
            'ip' => '192.168.12.77',
            'type' => 'http',
            'url' => 'http://192.168.12.77:8686/amati/public/login',
            'service' => 'Aplikasi AMATI',
        ],
        [
            'name' => 'SIDOKAR',
            'ip' => '192.168.12.31',
            'type' => 'http',
            'url' => 'http://192.168.12.31',
            'service' => 'Aplikasi SIDOKAR',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resource exporters
    |--------------------------------------------------------------------------
    |
    | Exporter ports are restricted at the host firewall to 192.168.12.22.
    |
    */

    'resource_exporters' => [
        'INACBG' => [
            'url' => 'http://192.168.12.30:9182/metrics',
            'platform' => 'windows',
            'boot_metric' => 'windows_system_boot_time_timestamp',
        ],
        'TILAKA' => [
            'url' => 'http://192.168.12.201:9100/metrics',
            'platform' => 'linux',
            'boot_metric' => 'node_boot_time_seconds',
        ],
        'AMATI' => [
            'url' => 'http://192.168.12.77:9182/metrics',
            'platform' => 'windows',
            'boot_metric' => 'windows_system_boot_time_timestamp',
        ],
        'SIDOKAR' => [
            'url' => 'http://192.168.12.31:9182/metrics',
            'platform' => 'windows',
            'boot_metric' => 'windows_system_boot_time_timestamp',
        ],
    ],
];
