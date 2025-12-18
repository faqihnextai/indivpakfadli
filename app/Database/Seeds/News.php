<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class News extends Seeder
{
    public function run()
    {
        // membuat data riwayat perusahaan
        $news_data = [
            [
                'title'     => 'Pendirian Resmi dan Registrasi Perusahaan',
                'slug'      => '2015-pendirian-perusahaan',
                'content'   => 'CV Sumber Jaya resmi didirikan pada awal tahun 2015, berfokus pada distribusi bahan baku sektor manufaktur di wilayah Jawa Barat.',
                'status'    => 'published',
                'author'    => 'Admin',
                'created_at'=> date('Y-m-d H:i:s', strtotime('2015-03-01'))
            ],
            [
                'title'     => 'Memperoleh Sertifikasi Kualitas ISO 9001',
                'slug'      => '2018-sertifikasi-iso-9001',
                'content'   => 'Pada tahun 2018, kami berhasil meraih sertifikasi ISO 9001, menandai komitmen kami terhadap sistem manajemen mutu yang berstandar internasional.',
                'status'    => 'published',
                'author'    => 'Admin',
                'created_at'=> date('Y-m-d H:i:s', strtotime('2018-07-15'))
            ],
            [
                'title'     => 'Ekspansi Gudang dan Jaringan Distribusi ke Luar Jawa',
                'slug'      => '2022-ekspansi-distribusi',
                'content'   => 'Melihat permintaan pasar yang meningkat, CV Sumber Jaya membuka gudang regional baru, memperluas jangkauan distribusi hingga ke Sumatera dan Kalimantan.',
                'status'    => 'published',
                'author'    => 'Admin',
                'created_at'=> date('Y-m-d H:i:s', strtotime('2022-11-05'))
            ]
        ];

        foreach($news_data as $data){
            // insert semua data ke tabel
            $this->db->table('news')->insert($data);
        }
        
    }
}