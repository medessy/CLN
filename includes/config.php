<?php

declare(strict_types=1);

const APP_NAME = 'Collaborative Logistics Network';
const APP_VERSION = 'v2';
const SESSION_TIMEOUT_SECONDS = 1800;

$env = [
    'db_host' => getenv('CLN_DB_HOST') ?: '127.0.0.1',
    'db_name' => getenv('CLN_DB_NAME') ?: 'cln',
    'db_user' => getenv('CLN_DB_USER') ?: 'root',
    'db_pass' => getenv('CLN_DB_PASS') ?: '',
];
