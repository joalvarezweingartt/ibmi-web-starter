<?php
return [
    'db2' => [
        'dsn' => env('IBMI_DB2_DSN', 'odbc:DSN=IBMI'),
        'username' => env('IBMI_DB2_USER', ''),
        'password' => env('IBMI_DB2_PASS', ''),
    ],
    'xmlservice' => [
        'host' => env('IBMI_XML_HOST', 'localhost'),
        'user' => env('IBMI_XML_USER', ''),
        'password' => env('IBMI_XML_PASS', ''),
    ],
];
