<?php
require 'vendor/autoload.php';
$app = Config\Services::codeigniter(new Config\App());
$app->initialize();

$userModel = new \App\Models\UserModel();
$data = [
    'username' => 'test_'.time(),
    'email' => time().'@example.com',
    'password' => password_hash('123456', PASSWORD_DEFAULT),
    'foto_profil' => 'default.png',
    'created_at' => date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s')
];

if (!$userModel->insert($data)) {
    var_dump($userModel->errors());
} else {
    echo "inserted successfully";
}
