<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $employees = [
            [
                'name' => 'Bambang Sudiro',
                'position' => 'Chief Executive Officer (CEO)',
                'contact' => 'bambang.sudiro@cvsumberjaya.id',
                'bio' => 'Visioner dan pemimpin utama CV Sumber Jaya. Fokus pada strategi bisnis jangka panjang dan inovasi produk.',
                'photo_url' => 'images/employees/photo_ceo.jpg', // Path gambar dummy
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Siti Aminah',
                'position' => 'Chief Operating Officer (COO)',
                'contact' => 'siti.aminah@cvsumberjaya.id',
                'bio' => 'Bertanggung jawab atas operasional harian, memastikan efisiensi dan kelancaran semua departemen.',
                'photo_url' => 'images/employees/photo_coo.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Joko Permana',
                'position' => 'Kepala Divisi Keuangan',
                'contact' => 'joko.permana@cvsumberjaya.id',
                'bio' => 'Ahli dalam perencanaan anggaran, analisis investasi, dan manajemen risiko finansial perusahaan.',
                'photo_url' => 'images/employees/photo_finance.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Rina Wijaya',
                'position' => 'Manajer Pemasaran',
                'contact' => 'rina.wijaya@cvsumberjaya.id',
                'bio' => 'Memimpin tim pemasaran untuk membangun merek yang kuat dan menjalankan kampanye digital yang efektif.',
                'photo_url' => 'images/employees/photo_marketing.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Hadi Susanto',
                'position' => 'Manajer Produksi',
                'contact' => 'hadi.susanto@cvsumberjaya.id',
                'bio' => 'Memastikan kualitas dan kuantitas produk sesuai dengan standar tertinggi perusahaan.',
                'photo_url' => 'images/employees/photo_production.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Dewi Lestari',
                'position' => 'Staf Sumber Daya Manusia (HRD)',
                'contact' => 'dewi.lestari@cvsumberjaya.id',
                'bio' => 'Bertanggung jawab atas rekrutmen, pelatihan, dan kesejahteraan seluruh karyawan.',
                'photo_url' => 'images/employees/photo_hrd.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Faisal Akbar',
                'position' => 'Analis Data',
                'contact' => 'faisal.akbar@cvsumberjaya.id',
                'bio' => 'Menganalisis data pasar dan operasional untuk memberikan insight strategis bagi manajemen.',
                'photo_url' => 'images/employees/photo_analyst.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Citra Handayani',
                'position' => 'Spesialis Logistik',
                'contact' => 'citra.handayani@cvsumberjaya.id',
                'bio' => 'Mengelola rantai pasokan dan distribusi produk secara efisien.',
                'photo_url' => 'images/employees/photo_logistic.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Ahmad Rosyid',
                'position' => 'Supervisor Gudang',
                'contact' => 'ahmad.rosyid@cvsumberjaya.id',
                'bio' => 'Memimpin tim gudang dan mengurus inventaris barang masuk dan keluar.',
                'photo_url' => 'images/employees/photo_warehouse.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Lina Martha',
                'position' => 'Staf Penjualan',
                'contact' => 'lina.martha@cvsumberjaya.id',
                'bio' => 'Berinteraksi langsung dengan pelanggan, membangun hubungan baik dan mencapai target penjualan.',
                'photo_url' => 'images/employees/photo_sales1.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Taufik Hidayat',
                'position' => 'Staf Penjualan',
                'contact' => 'taufik.hidayat@cvsumberjaya.id',
                'bio' => 'Fokus pada pengembangan pasar baru dan penetrasi produk di wilayah yang ditargetkan.',
                'photo_url' => 'images/employees/photo_sales2.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Maria Octavia',
                'position' => 'Desainer Grafis',
                'contact' => 'maria.octavia@cvsumberjaya.id',
                'bio' => 'Menciptakan semua materi visual dan branding perusahaan, dari digital hingga cetak.',
                'photo_url' => 'images/employees/photo_designer.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Wayan Putra',
                'position' => 'Teknisi Lapangan',
                'contact' => 'wayan.putra@cvsumberjaya.id',
                'bio' => 'Melakukan instalasi dan perbaikan peralatan di lapangan untuk klien.',
                'photo_url' => 'images/employees/photo_teknisi1.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Slamet Riyadi',
                'position' => 'Staf Administrasi',
                'contact' => 'slamet.riyadi@cvsumberjaya.id',
                'bio' => 'Mendukung kebutuhan administratif kantor dan mengelola dokumen penting.',
                'photo_url' => 'images/employees/photo_admin.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Eko Prasetyo',
                'position' => 'Quality Control',
                'contact' => 'eko.prasetyo@cvsumberjaya.id',
                'bio' => 'Memastikan setiap produk yang keluar dari pabrik memenuhi spesifikasi kualitas yang telah ditetapkan.',
                'photo_url' => 'images/employees/photo_qc.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Memuat Model
        $employeeModel = new \App\Models\EmployeeModel();

        // Menyisipkan data ke tabel employees
        foreach ($employees as $employee) {
            $employeeModel->insert($employee);
        }
    }
}