<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PhotoModel;

class Profile extends BaseController
{
    protected $helpers = ['form', 'url'];
    protected $userModel;
    protected $photoModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->photoModel = new PhotoModel();
    }

    public function index($username = null)
    {
        if (!$username) {
            if (!session()->get('logged_in')) {
                return redirect()->to('/auth/login');
            }
            $username = session()->get('username');
        }

        $user = $this->userModel->getUserByUsername($username);

        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User tidak ditemukan');
        }

        $perPage = 12;
        $page = $this->request->getVar('page') ?? 1;
        $offset = ($page - 1) * $perPage;

        $photos = $this->photoModel->getPhotosByUser($user['id'], $perPage, $offset);
        $totalPhotos = $this->photoModel->getPhotosByUserCount($user['id']);

        $pager = \Config\Services::pager();
        $pagerLinks = $pager->makeLinks($page, $perPage, $totalPhotos, 'default');

        $data = [
            'title' => 'Profil ' . $user['username'] . ' - Photo Stoker',
            'user' => $user,
            'photos' => $photos,
            'pager' => $pagerLinks,
            'totalPhotos' => $totalPhotos,
            'isOwnProfile' => $user['id'] == session()->get('user_id'),
        ];

        return view('profile/index', $data);
    }

    public function edit()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $userId = session()->get('user_id');
        $user = $this->userModel->getUserById($userId);

        $data = [
            'title' => 'Edit Profil - Photo Stoker',
            'user' => $user,
            'validation' => \Config\Services::validation(),
        ];

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'username' => [
                    'label' => 'Username',
                    'rules' => 'required|is_unique[users.username,id,' . $userId . ']|min_length[3]|max_length[100]',
                    'errors' => [
                        'required' => 'Username harus diisi',
                        'is_unique' => 'Username sudah terdaftar',
                        'min_length' => 'Username minimal 3 karakter',
                    ]
                ],
                'email' => [
                    'label' => 'Email',
                    'rules' => 'required|valid_email|is_unique[users.email,id,' . $userId . ']|max_length[100]',
                    'errors' => [
                        'required' => 'Email harus diisi',
                        'valid_email' => 'Format email tidak valid',
                        'is_unique' => 'Email sudah terdaftar',
                    ]
                ],
            ];

            // Validasi upload foto profil jika ada
            $fileFoto = $this->request->getFile('foto_profil');
            if ($fileFoto && $fileFoto->getName() !== '') {
                $rules['foto_profil'] = [
                    'label' => 'Foto Profil',
                    'rules' => 'max_size[foto_profil,2048]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/gif,image/png,image/webp]',
                    'errors' => [
                        'max_size' => 'Ukuran file maksimal 2MB',
                        'is_image' => 'File harus berupa gambar',
                        'mime_in' => 'Format gambar harus JPG, JPEG, GIF, PNG, atau WEBP',
                    ]
                ];
            }

            if ($this->validate($rules)) {
                $updateData = [
                    'username' => $this->request->getPost('username'),
                    'email' => $this->request->getPost('email'),
                ];

                // Handle upload foto profil
                if ($fileFoto && $fileFoto->getName() !== '') {
                    $fileName = $fileFoto->getRandomName();
                    $fileFoto->move(ROOTPATH . 'public/uploads/profile', $fileName);

                    // Hapus foto profil lama jika ada
                    if ($user['foto_profil'] && file_exists(ROOTPATH . 'public/uploads/profile/' . $user['foto_profil'])) {
                        unlink(ROOTPATH . 'public/uploads/profile/' . $user['foto_profil']);
                    }

                    $updateData['foto_profil'] = $fileName;
                }

                if ($this->userModel->update($userId, $updateData)) {
                    // Update session
                    session()->set([
                        'username' => $updateData['username'],
                        'email' => $updateData['email'],
                    ]);

                    if (isset($updateData['foto_profil'])) {
                        session()->set('foto_profil', $updateData['foto_profil']);
                    }

                    session()->setFlashdata('success', 'Profil berhasil diperbarui!');
                    return redirect()->to('/profile');
                } else {
                    session()->setFlashdata('error', 'Update profil gagal. Coba lagi.');
                }
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('profile/edit', $data);
    }
}
