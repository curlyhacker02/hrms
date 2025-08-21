<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Authentication\Authenticators\Session;
use CodeIgniter\Shield\Entities\User;
use League\OAuth2\Client\Provider\Github;
use League\OAuth2\Client\Provider\GithubResourceOwner;
use CodeIgniter\Shield\Authentication\Authenticators\Session as SessionAuthenticator;

class GithubAuthController extends BaseController
{
    protected $auth;
    protected $session;

    public function __construct()
    {
        $this->auth = service('auth');
        $this->session = service('session');
    }

    protected function provider(): Github
    {
        $config = config('Auth')->socialProviders['github'];
        
        if (empty($config['clientId']) || empty($config['clientSecret'])) {
            throw new \RuntimeException('GitHub OAuth credentials are not configured.');
        }
        
        return new Github([
            'clientId'     => $config['clientId'],
            'clientSecret' => $config['clientSecret'],
            'redirectUri'  => $config['redirectUri'] ?? base_url('auth/callback/github'),
        ]);
    }

    public function githubRedirect()
    {
        try {
            $provider = $this->provider();
            $authUrl = $provider->getAuthorizationUrl([
                'scope' => ['user:email']
            ]);
            
            // Store state in session to prevent CSRF
            $this->session->set('oauth2state', $provider->getState());
            
            return redirect()->to($authUrl);
        } catch (\Exception $e) {
            log_message('error', 'GitHub OAuth Redirect Error: ' . $e->getMessage());
            return redirect()->to('/login')
                ->with('error', 'Could not connect to GitHub. Please try again later.');
        }
    }

    public function githubCallback()
    {
        $provider = $this->provider();
        $code = $this->request->getGet('code');
        $state = $this->request->getGet('state');

        // Verify state matches what we stored
        if (empty($state) || ($state !== $this->session->get('oauth2state'))) {
            $this->session->remove('oauth2state');
            return redirect()->to('/login')->with('error', 'Invalid state');
        }

        if (!$code) {
            return redirect()->to('/login')->with('error', 'No authorization code received');
        }

        try {
            // Try to get an access token using the authorization code grant
            $token = $provider->getAccessToken('authorization_code', [
                'code' => $code
            ]);

            // Get the user details
            /** @var GithubResourceOwner $githubUser */
            $githubUser = $provider->getResourceOwner($token);
            $githubData = $githubUser->toArray();
            
            // Get the email if available
            $email = $githubUser->getEmail() ?? $githubUser->getNickname() . '@users.noreply.github.com';
            $username = $githubUser->getNickname();
            $name = $githubUser->getName() ?? $username;

            // Get the users provider
            $users = auth()->getProvider();
            
            // Check if user exists by email
            $existingUser = $users->where('email', $email)->first();
            
            if ($existingUser) {
                // Log in existing user
                $auth = service('auth');
                $auth->login($existingUser);
            } else {
                // Create a new user
                $user = new User([
                    'username' => $username,
                    'email'    => $email,
                    'password' => bin2hex(random_bytes(32)), // Random password since we're using OAuth
                    'name'     => $name,
                    'active'   => 1,
                ]);
                
                $users->save($user);
                
                // Get the new user with ID
                $user = $users->findById($users->getInsertID());
                
                // Add user to default group if not already in it
                if (!$user->inGroup('user')) {
                    $user->addGroup('user');
                }
                
                // Save the user to get the ID if it's a new user
                $users->save($user);
            }

            // Manually set the user in the session
            $session = session();
            $session->set('logged_in', true);
            $session->set('user', ['id' => $user->id]);
            
            // Set the user in the auth service
            $auth = service('auth');
            $auth->login($user);
            
            // Clear the state
            $this->session->remove('oauth2state');
            
            // Regenerate session ID to prevent session fixation
            $session->regenerate(true);
            
            // Get the redirect URL
            $redirect = $session->getTempdata('redirect_after_login') ?? '/dashboard';
            
            // Clear any redirect_after_login tempdata
            $session->removeTempdata('redirect_after_login');
            
            // Set success message
            $session->setFlashdata('message', 'Successfully logged in with GitHub!');
            
            return redirect()->to($redirect);
            
        } catch (\Exception $e) {
            // Log the full error with stack trace for debugging
            log_message('error', 'GitHub OAuth Error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            // Clear any existing session data
            if (session_status() === PHP_SESSION_ACTIVE) {
                $session = session();
                $session->remove('oauth2state');
                $session->remove('user');
                $session->remove('logged_in');
                $session->destroy();
            }
            
            // For development, show detailed error
            $errorMessage = ENVIRONMENT === 'development' 
                ? 'GitHub Authentication Error: ' . $e->getMessage()
                : 'Failed to authenticate with GitHub. Please try again.';
                
            return redirect()->to('/login')
                ->with('error', $errorMessage);
        }
    }
}