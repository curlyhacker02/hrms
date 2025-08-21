<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class TestController extends Controller
{
    public function index()
    {
        try {
            // Check if setting function exists
            if (!function_exists('setting')) {
                return "Setting function does not exist";
            }

            // Try to get a setting
            $redirects = setting('Auth.redirects');
            
            return print_r($redirects, true);
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}
