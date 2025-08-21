<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;

class AuthSettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            'Auth' => [
                'redirects' => [
                    'register' => '/',
                    'login' => '/',
                    'logout' => 'login',
                    'force_reset' => '/',
                    'permission_denied' => '/',
                    'group_denied' => '/',
                ],
            ],
        ];

        $builder = $this->db->table('settings');
        
        foreach ($settings as $class => $config) {
            foreach ($config as $key => $value) {
                if (is_array($value)) {
                    $value = json_encode($value);
                }
                
                $builder->insert([
                    'class' => $class,
                    'key' => $key,
                    'value' => $value,
                    'type' => 'string',
                    'context' => 'app',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}
