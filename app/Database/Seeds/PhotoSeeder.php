<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PhotoSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id' => 1,
                'judul' => 'Sunset di Pantai Bali',
                'deskripsi' => 'Keindahan matahari terbenam yang menakjubkan di pantai Bali dengan warna-warna yang sangat indah. Dipotret dengan teknik long exposure untuk hasil maksimal.',
                'harga' => 150000,
                'kategori' => 'Landscape',
                'filename' => 'sample-sunset.jpg',
                'views' => 42,
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
            ],
            [
                'user_id' => 1,
                'judul' => 'Potret Wajah Profesional',
                'deskripsi' => 'Fotografi portrait profesional dengan pencahayaan studio dan background minimalis. Sempurna untuk keperluan profile professional maupun social media.',
                'harga' => 200000,
                'kategori' => 'Portrait',
                'filename' => 'sample-portrait.jpg',
                'views' => 38,
                'created_at' => date('Y-m-d H:i:s', strtotime('-4 days')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-4 days')),
            ],
            [
                'user_id' => 2,
                'judul' => 'Arsitektur Kota Modern',
                'deskripsi' => 'Fotografi arsitektur bangunan-bangunan modern di kota besar. Menampilkan geometri dan desain arsitektur yang unik dengan perspective dan composition yang menarik.',
                'harga' => 175000,
                'kategori' => 'Architecture',
                'filename' => 'sample-architecture.jpg',
                'views' => 28,
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
            [
                'user_id' => 2,
                'judul' => 'Bunga Liar di Musim Semi',
                'deskripsi' => 'Koleksi fotografi alam yang indah menampilkan berbagai jenis bunga liar di musim semi dengan warna-warna yang cerah dan fresh. Sempurna untuk dekorasi.',
                'harga' => 120000,
                'kategori' => 'Nature',
                'filename' => 'sample-flowers.jpg',
                'views' => 55,
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
            [
                'user_id' => 3,
                'judul' => 'Lion Safari Africa',
                'deskripsi' => 'Fotografi wildlife menakjubkan dari safari di Africa. Menampilkan lion dan berbagai satwa liar lainnya dalam habitat alami mereka. High quality dengan detail sempurna.',
                'harga' => 250000,
                'kategori' => 'Wildlife',
                'filename' => 'sample-wildlife.jpg',
                'views' => 67,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 days')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-1 days')),
            ],
            [
                'user_id' => 3,
                'judul' => 'Produk Photography Setup',
                'deskripsi' => 'Fotografi produk profesional dengan lighting dan composition sempurna. Ideal untuk katalog produk, website e-commerce, atau marketing materials.',
                'harga' => 100000,
                'kategori' => 'Product',
                'filename' => 'sample-product.jpg',
                'views' => 18,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('photos')->insertBatch($data);
    }
}
