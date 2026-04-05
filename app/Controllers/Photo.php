<?php

namespace App\Controllers;

use App\Models\PhotoModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class Photo extends BaseController
{
    protected $helpers = ['form', 'url', 'filesystem'];
    protected $photoModel;
    protected $userModel;

    public function __construct()
    {
        $this->photoModel = new PhotoModel();
        $this->userModel = new UserModel();
    }


    public function upload()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Upload Foto - Photo Stoker',
            'validation' => \Config\Services::validation(),
        ];

        if (strtolower($this->request->getMethod()) === 'post') {
            $rules = [
                'judul' => [
                    'label' => 'Judul Foto',
                    'rules' => 'required|min_length[3]|max_length[255]',
                    'errors' => [
                        'required' => 'Judul foto harus diisi',
                        'min_length' => 'Judul minimal 3 karakter',
                    ]
                ],
                'deskripsi' => [
                    'label' => 'Deskripsi',
                    'rules' => 'required|min_length[10]',
                    'errors' => [
                        'required' => 'Deskripsi harus diisi',
                        'min_length' => 'Deskripsi minimal 10 karakter',
                    ]
                ],
                'harga' => [
                    'label' => 'Harga',
                    'rules' => 'required|numeric|greater_than_equal_to[0]',
                    'errors' => [
                        'required' => 'Harga harus diisi',
                        'numeric' => 'Harga harus berupa angka',
                    ]
                ],
                'kategori' => [
                    'label' => 'Kategori',
                    'rules' => 'required|max_length[100]',
                    'errors' => [
                        'required' => 'Kategori harus dipilih',
                    ]
                ],
                'file_foto' => [
                    'label' => 'File Foto',
                    'rules' => 'uploaded[file_foto]|max_size[file_foto,5120]|is_image[file_foto]|mime_in[file_foto,image/jpg,image/jpeg,image/gif,image/png,image/webp]',
                    'errors' => [
                        'uploaded' => 'File foto harus diupload',
                        'max_size' => 'Ukuran file maksimal 5MB',
                        'is_image' => 'File harus berupa gambar',
                        'mime_in' => 'Format gambar harus JPG, JPEG, GIF, PNG, atau WEBP',
                    ]
                ],
            ];

            if ($this->validate($rules)) {
                $file = $this->request->getFile('file_foto');

                // Generate nama file
                $fileName = $file->getRandomName();

                // Pindahkan file ke folder uploads
                $file->move(ROOTPATH . 'public/uploads', $fileName);

                $photoData = [
                    'user_id' => session()->get('user_id'),
                    'judul' => $this->request->getPost('judul'),
                    'deskripsi' => $this->request->getPost('deskripsi'),
                    'harga' => $this->request->getPost('harga'),
                    'kategori' => $this->request->getPost('kategori'),
                    'filename' => $fileName,
                    'views' => 0,
                ];

                if ($this->photoModel->insert($photoData)) {
                    session()->setFlashdata('success', 'Foto berhasil diupload!');
                    return redirect()->to('/photo/my-photos');
                } else {
                    session()->setFlashdata('error', 'Upload foto gagal. Coba lagi.');
                }
            } else {
                $data['validation'] = $this->validator;
            }
        }

        $data['categories'] = ['Landscape', 'Portrait', 'Street', 'Nature', 'Architecture', 'Fashion', 'Food', 'Travel', 'Wildlife', 'Product', 'Abstract', 'Other'];

        return view('photo/upload', $data);
    }

    // Halaman Edit Foto
    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $photo = $this->photoModel->getPhotoById($id);

        if (!$photo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Foto tidak ditemukan');
        }

        if ($photo['user_id'] != session()->get('user_id')) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses untuk mengedit foto ini');
        }

        $data = [
            'title' => 'Edit Foto - Photo Stoker',
            'photo' => $photo,
            'validation' => \Config\Services::validation(),
            'categories' => ['Landscape', 'Portrait', 'Street', 'Nature', 'Architecture', 'Fashion', 'Food', 'Travel', 'Wildlife', 'Product', 'Abstract', 'Other'],
        ];

        if (strtolower($this->request->getMethod()) === 'post') {
            $rules = [
                'judul' => [
                    'label' => 'Judul Foto',
                    'rules' => 'required|min_length[3]|max_length[255]',
                    'errors' => [
                        'required' => 'Judul foto harus diisi',
                        'min_length' => 'Judul minimal 3 karakter',
                    ]
                ],
                'deskripsi' => [
                    'label' => 'Deskripsi',
                    'rules' => 'required|min_length[10]',
                    'errors' => [
                        'required' => 'Deskripsi harus diisi',
                        'min_length' => 'Deskripsi minimal 10 karakter',
                    ]
                ],
                'harga' => [
                    'label' => 'Harga',
                    'rules' => 'required|numeric|greater_than_equal_to[0]',
                    'errors' => [
                        'required' => 'Harga harus diisi',
                        'numeric' => 'Harga harus berupa angka',
                    ]
                ],
                'kategori' => [
                    'label' => 'Kategori',
                    'rules' => 'required|max_length[100]',
                    'errors' => [
                        'required' => 'Kategori harus dipilih',
                    ]
                ],
            ];

            if ($this->validate($rules)) {
                $photoData = [
                    'judul' => $this->request->getPost('judul'),
                    'deskripsi' => $this->request->getPost('deskripsi'),
                    'harga' => $this->request->getPost('harga'),
                    'kategori' => $this->request->getPost('kategori'),
                ];

                if ($this->photoModel->update($id, $photoData)) {
                    session()->setFlashdata('success', 'Foto berhasil diperbarui!');
                    return redirect()->to('/photo/my-photos');
                } else {
                    session()->setFlashdata('error', 'Update foto gagal. Coba lagi.');
                }
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('photo/edit', $data);
    }

    // Halaman Delete Foto
    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $photo = $this->photoModel->getPhotoById($id);

        if (!$photo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Foto tidak ditemukan');
        }

        if ($photo['user_id'] != session()->get('user_id')) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses untuk menghapus foto ini');
        }

        
        $filePath = ROOTPATH . 'public/uploads/' . $photo['filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        
        if ($this->photoModel->delete($id)) {
            session()->setFlashdata('success', 'Foto berhasil dihapus!');
            return redirect()->to('/photo/my-photos');
        } else {
            session()->setFlashdata('error', 'Hapus foto gagal. Coba lagi.');
            return redirect()->to('/photo/my-photos');
        }
    }

    // Halaman Foto Saya
    public function myPhotos()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $userId = session()->get('user_id');
        $perPage = 12;
        $page = $this->request->getVar('page') ?? 1;
        $offset = ($page - 1) * $perPage;

        $photos = $this->photoModel->getPhotosByUser($userId, $perPage, $offset);
        $totalPhotos = $this->photoModel->getPhotosByUserCount($userId);

        $pager = \Config\Services::pager();
        $pagerLinks = $pager->makeLinks($page, $perPage, $totalPhotos, 'default_full');

        $data = [
            'title' => 'Foto Saya - Photo Stoker',
            'photos' => $photos,
            'pager' => $pagerLinks,
            'totalPhotos' => $totalPhotos,
        ];

        return view('photo/my-photos', $data);
    }

    
    public function detail($id)
    {
        $photo = $this->photoModel->getPhotoWithUser($id);

        if (!$photo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Foto tidak ditemukan');
        }

        
        $this->photoModel->incrementViews($id);

        $user = $this->userModel->getUserById($photo['user_id']);
        $userPhotosCount = $this->photoModel->getPhotosByUserCount($photo['user_id']);

        $data = [
            'title' => $photo['judul'] . ' - Photo Stoker',
            'photo' => $photo,
            'user' => $user,
            'userPhotosCount' => $userPhotosCount,
        ];

        return view('photo/detail', $data);
        
    }
}
