<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url'];
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function register()
    {
        $data = [
            'title' => 'Register - Photo Stoker',
            'validation' => \Config\Services::validation(),
        ];
        return view('auth/register', $data);
    }

    public function processRegister()
    {
        $data = [
            'title' => 'Register - Photo Stoker',
            'validation' => \Config\Services::validation(),
        ];

        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|is_unique[users.username]|min_length[3]|max_length[100]|regex_match[/^[a-zA-Z0-9_]+$/]',
                'errors' => [
                    'required' => 'Username harus diisi',
                    'is_unique' => 'Username sudah terdaftar',
                    'min_length' => 'Username minimal 3 karakter',
                    'regex_match' => 'Username hanya boleh huruf, angka, dan underscore',
                ]
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required|valid_email|is_unique[users.email]|max_length[100]',
                'errors' => [
                    'required' => 'Email harus diisi',
                    'valid_email' => 'Format email tidak valid',
                    'is_unique' => 'Email sudah terdaftar',
                ]
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[6]|max_length[255]',
                'errors' => [
                    'required' => 'Password harus diisi',
                    'min_length' => 'Password minimal 6 karakter',
                ]
            ],
            'confirm_password' => [
                'label' => 'Konfirmasi Password',
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password harus diisi',
                    'matches' => 'Password tidak cocok',
                ]
            ],
        ];

        if ($this->validate($rules)) {
            $userData = [
                'username' => $this->request->getPost('username'),
                'email' => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'foto_profil' => 'default.png',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            
            if ($this->userModel->skipValidation(true)->insert($userData)) {
                session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
                return redirect()->to('/auth/login');
            } else {
                session()->setFlashdata('error', 'Registrasi gagal. Coba lagi.');
            }
        } else {
            $data['validation'] = $this->validator;
        }

        return view('auth/register', $data);
    }

    public function login()
    {
        $data = [
            'title' => 'Login - Photo Stoker',
            'validation' => \Config\Services::validation(),
        ];
        return view('auth/login', $data);
    }

    public function processLogin()
    {
        $data = [
            'title' => 'Login - Photo Stoker',
            'validation' => \Config\Services::validation(),
        ];

        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Username harus diisi',
                ]
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password harus diisi',
                ]
            ],
        ];

        if ($this->validate($rules)) {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $user = $this->userModel->authenticate($username, $password);

            if ($user) {
                session()->set([
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'foto_profil' => $user['foto_profil'],
                    'logged_in' => true,
                ]);

                session()->setFlashdata('success', 'Login berhasil!');
                return redirect()->to('/home/index');
            } else {
                session()->setFlashdata('error', 'Username atau password salah');
            }
        } else {
            $data['validation'] = $this->validator;
                }

        return view('auth/login', $data);
    }

    public function logout()
    {
        session()->destroy();
        session()->setFlashdata('success', 'Logout berhasil!');
        return redirect()->to('/');
    }
}
