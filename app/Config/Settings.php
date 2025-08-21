<?php

namespace Config;

use CodeIgniter\Settings\Config\Settings as BaseSettings;

class Settings extends BaseSettings
{
    /**
     * --------------------------------------------------------------------------
     * Available Handlers
     * --------------------------------------------------------------------------
     *
     * The available handlers that can be used to store and retrieve settings.
     *
     * @var string[]
     */
    public $handlers = ['database'];

    /**
     * --------------------------------------------------------------------------
     * Database Handler
     * --------------------------------------------------------------------------
     *
     * Configuration for the database handler.
     *
     * @var array<string, mixed>
     */
    public $database = [
        'class' => 'CodeIgniter\\Settings\\Handlers\\DatabaseHandler',
        'table' => 'settings',
        'group' => 'default',
    ];

    /**
     * --------------------------------------------------------------------------
     * Cache Settings
     * --------------------------------------------------------------------------
     *
     * @var array<string, mixed>
     */
    public $cache = [
        'class' => 'CodeIgniter\\Settings\\Handlers\\CacheHandler',
        'store' => 'file',
        'prefix' => 'settings_',
        'ttl' => 300, // 5 minutes
    ];
}
