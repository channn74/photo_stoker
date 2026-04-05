<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username' => 'fotografer1',
                'email' => 'fotografer1@photostoker.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'foto_profil' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'fotografer2',
                'email' => 'fotografer2@photostoker.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'foto_profil' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'fotografer3',
                'email' => 'fotografer3@photostoker.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'foto_profil' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
