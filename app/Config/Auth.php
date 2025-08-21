<?php

namespace Config;

use CodeIgniter\Shield\Config\Auth as ShieldAuth;
use CodeIgniter\Shield\Authentication\Authenticators\Session;
use CodeIgniter\Shield\Authentication\Actions\LoginAction;
use CodeIgniter\Shield\Authentication\Actions\RegisterAction;
use CodeIgniter\Shield\Authentication\Actions\SocialAuth;

class Auth extends ShieldAuth
{
    public array $socialProviders = [];
    
    /**
     * Specifies the class to use for various authentication actions.
     * Disable actions by setting them to null
     *
     * @var array<string, class-string|null>
     */
    public array $actions = [
        'login'    => null, // Disable login action since we're using GitHub OAuth
        'register' => null, // Disable registration action since we're using GitHub OAuth
        'social'   => null, // Disable social action since we're handling it manually
    ];
    
    /**
     * @var array List of actions that should be run before login
     */
    public array $actionLogin = [];
    
    /**
     * @var array List of actions that should be run before registration
     */
    public array $actionRegister = [];

    /**
     * @var array<string, string>
     */
    public array $authenticators = [
        'session' => Session::class,
    ];

    /**
     * @var string
     */
    public string $defaultAuthenticator = 'session';

    /**
     * @var array<string, mixed>
     */
    public array $sessionConfig = [
        'field' => 'user',
        'allowRemembering' => true,
        'rememberCookieName' => 'remember',
        'rememberLength' => 30 * 24 * 60 * 60, // 30 days in seconds
    ];

    /**
     * @var bool
     */
    public bool $allowRegistration = true;

    /**
     * @var array<int, string>
     */
    public array $validFields = ['email'];

    /**
     * @var string
     */
    public string $usernameField = 'email';

    /**
     * @var bool
     */
    public bool $allowRemembering = true;

    /**
     * @var int
     */
    public int $minimumPasswordLength = 8;

    /**
     * @var bool
     */
    public bool $requireActivation = false;

    public function __construct()
    {
        parent::__construct();
        
        // Load GitHub OAuth credentials from .env
        $this->socialProviders['github'] = [
            'clientId'     => env('GITHUB_CLIENT_ID'),
            'clientSecret' => env('GITHUB_CLIENT_SECRET'),
            'redirectUri'  => 'http://localhost:8080/auth/callback/github',
            'scopes'       => ['user:email'],
        ];

        // Apply any runtime configuration here if needed
    }
}