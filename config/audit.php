<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Audit Log Configuration
    |--------------------------------------------------------------------------
    |
    | This file is for configuring the audit log system.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Enable Audit Logging
    |--------------------------------------------------------------------------
    |
    | This option controls whether audit logging is enabled.
    |
    */
    'enabled' => env('AUDIT_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Queue Audit Logs
    |--------------------------------------------------------------------------
    |
    | This option determines if audit logs should be queued.
    | Queuing can improve performance but delays log persistence.
    |
    */
    'queue' => env('AUDIT_QUEUE', false),

    /*
    |--------------------------------------------------------------------------
    | Audit Log Model
    |--------------------------------------------------------------------------
    |
    | This option allows you to override the default audit log model.
    |
    */
    'model' => \App\Models\AuditLog::class,

    /*
    |--------------------------------------------------------------------------
    | Excluded Attributes
    |--------------------------------------------------------------------------
    |
    | Attributes that should be excluded from audit logs.
    |
    */
    'excluded_attributes' => [
        'password',
        'remember_token',
        'api_token',
        'token',
        'secret',
    ],

    /*
    |--------------------------------------------------------------------------
    | Maximum Log Age
    |--------------------------------------------------------------------------
    |
    | Maximum age in days before audit logs are cleaned up.
    | Set to null to keep logs forever.
    |
    */
    'max_age_days' => env('AUDIT_MAX_AGE_DAYS', 365),
];