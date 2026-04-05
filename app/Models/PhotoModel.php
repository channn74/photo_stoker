<?php

namespace App\Models;

use CodeIgniter\Model;

class PhotoModel extends Model
{
    protected $table = 'photos';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['user_id', 'judul', 'deskripsi', 'harga', 'kategori', 'filename', 'views'];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'judul' => 'required|min_length[3]|max_length[255]',
        'deskripsi' => 'required|min_length[10]',
        'harga' => 'required|numeric',
        'kategori' => 'required|max_length[100]',
        'filename' => 'required',
    ];

    protected $validationMessages = [
        'judul' => [
            'required' => 'Judul foto harus diisi',
            'min_length' => 'Judul minimal 3 karakter',
        ],
        'deskripsi' => [
            'required' => 'Deskripsi harus diisi',
            'min_length' => 'Deskripsi minimal 10 karakter',
        ],
        'harga' => [
            'required' => 'Harga harus diisi',
            'numeric' => 'Harga harus berupa angka',
        ],
        'kategori' => [
            'required' => 'Kategori harus dipilih',
        ],
    ];

    protected $skipValidation = false;

    public function getPhotoById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function getPhotosByUser($userId, $limit = 10, $offset = 0)
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    public function getPhotosByUserCount($userId)
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    public function getLatestPhotos($limit = 12, $offset = 0)
    {
        return $this->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    public function getLatestPhotosCount()
    {
        return $this->countAllResults();
    }

    public function getPopularPhotos($limit = 12, $offset = 0)
    {
        return $this->orderBy('views', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    public function searchPhotos($keyword, $limit = 12, $offset = 0)
    {
        return $this->like('judul', $keyword)
            ->orLike('deskripsi', $keyword)
            ->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    public function searchPhotosCount($keyword)
    {
        return $this->like('judul', $keyword)
            ->orLike('deskripsi', $keyword)
            ->countAllResults();
    }

    public function searchByCategory($kategori, $limit = 12, $offset = 0)
    {
        return $this->where('kategori', $kategori)
            ->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    public function searchByCategoryCount($kategori)
    {
        return $this->where('kategori', $kategori)->countAllResults();
    }

    public function getPhotoWithUser($id)
    {
        return $this->select('photos.*, users.username, users.foto_profil')
            ->join('users', 'users.id = photos.user_id')
            ->where('photos.id', $id)
            ->first();
    }

    public function getLatestPhotosWithUser($limit = 12, $offset = 0)
    {
        return $this->select('photos.*, users.username, users.foto_profil')
            ->join('users', 'users.id = photos.user_id')
            ->orderBy('photos.created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    public function getAllCategories()
    {
        return $this->select('kategori')
            ->distinct()
            ->whereNotIn('kategori', [''])
            ->orderBy('kategori', 'ASC')
            ->findAll();
    }

    public function incrementViews($id)
    {
        $this->set('views', 'views+1', false)
            ->where('id', $id)
            ->update();
    }
}
