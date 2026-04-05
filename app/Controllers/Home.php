<?php

namespace App\Controllers;

use App\Models\PhotoModel;

class Home extends BaseController
{
    protected $photoModel;

    public function __construct()
    {
        $this->photoModel = new PhotoModel();
    }

    public function index()
    {
        $perPage = 12;
        $page = $this->request->getVar('page') ?? 1;
        $offset = ($page - 1) * $perPage;

        $photos = $this->photoModel->getLatestPhotosWithUser($perPage, $offset);
        $totalPhotos = $this->photoModel->getLatestPhotosCount();

        $pager = \Config\Services::pager();
        $pagerLinks = $pager->makeLinks($page, $perPage, $totalPhotos, 'default_full');

        $data = [
            'title' => 'Beranda - Photo Stoker',
            'photos' => $photos,
            'pager' => $pagerLinks,
        ];

        return view('home/index', $data);
    }

    public function explore()
    {
        $perPage = 12;
        $page = $this->request->getVar('page') ?? 1;
        $offset = ($page - 1) * $perPage;

        $search = $this->request->getVar('search') ?? '';
        $category = $this->request->getVar('category') ?? '';

        if ($search) {
            $photos = $this->photoModel->select('photos.*, users.username, users.foto_profil')
                ->join('users', 'users.id = photos.user_id')
                ->like('photos.judul', $search)
                ->orLike('photos.deskripsi', $search)
                ->orderBy('photos.created_at', 'DESC')
                ->limit($perPage, $offset)
                ->findAll();

            $totalPhotos = $this->photoModel->like('judul', $search)
                ->orLike('deskripsi', $search)
                ->countAllResults();
        } elseif ($category) {
            $photos = $this->photoModel->select('photos.*, users.username, users.foto_profil')
                ->join('users', 'users.id = photos.user_id')
                ->where('photos.kategori', $category)
                ->orderBy('photos.created_at', 'DESC')
                ->limit($perPage, $offset)
                ->findAll();

            $totalPhotos = $this->photoModel->where('kategori', $category)->countAllResults();
        } else {
            $photos = $this->photoModel->getLatestPhotosWithUser($perPage, $offset);
            $totalPhotos = $this->photoModel->getLatestPhotosCount();
        }

        $pager = \Config\Services::pager();
        $pagerLinks = $pager->makeLinks($page, $perPage, $totalPhotos, 'default_full');

        $categories = $this->photoModel->getAllCategories();

        $data = [
            'title' => 'Explore Foto - Photo Stoker',
            'photos' => $photos,
            'pager' => $pagerLinks,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
        ];

        return view('home/explore', $data);
    }
}
