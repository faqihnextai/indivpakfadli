<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToNewsTable extends Migration
{
    public function up()
    {
        // Tambahkan kolom 'image' ke tabel 'news'
        $this->forge->addColumn('news', [
            'image' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
                'after' => 'slug', // Penempatan kolom (opsional)
            ],
        ]);
    }

    public function down()
    {
        // Hapus kolom 'image' dari tabel 'news' jika terjadi rollback
        $this->forge->dropColumn('news', 'image');
    }
}