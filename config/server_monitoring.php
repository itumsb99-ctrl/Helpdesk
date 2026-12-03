<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Hospital server monitoring targets
    |--------------------------------------------------------------------------
    |
    | These first checks only verify application HTTP responses or a TCP port.
    | CPU, memory, disk, and uptime metrics will be added after remote access
    | methods are configured safely on each operating system.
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
];
