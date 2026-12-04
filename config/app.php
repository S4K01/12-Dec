<?php
declare(strict_types=1);

return [
    'name'          => getenv('APP_NAME') ?: '12/DEC Graduation Stage Studio v2',
    'env'           => getenv('APP_ENV') ?: 'local',
    'debug'         => filter_var(getenv('APP_DEBUG') ?: 'true', FILTER_VALIDATE_BOOLEAN),
    'url'           => rtrim((string) (getenv('APP_URL') ?: 'http://localhost:8083'), '/'),
    'base_path'     => rtrim((string) (getenv('APP_BASE_PATH') ?: ''), '/'),
    'default_lang'  => in_array(getenv('DEFAULT_LANG') ?: 'ar', ['ar', 'en'], true) ? (string) getenv('DEFAULT_LANG') : 'ar',
    'timezone'      => getenv('TIMEZONE') ?: 'Africa/Cairo',
    'edition'       => 'v2-localhost-offline',
    'schema_ver'    => '12DEC_STAGE_V2',
];
