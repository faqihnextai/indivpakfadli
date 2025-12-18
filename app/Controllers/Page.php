<?php 

namespace App\Controllers;

use App\Models\EmployeeModel; // Import EmployeeModel
use CodeIgniter\Controller;

class Page extends BaseController
{
    /**
     * Menampilkan halaman About Us.
     */
    public function about ()
    {
        echo view ("about");
    }
    
    /**
     * Menampilkan daftar pegawai dengan fitur Filter dan Sortir.
     */
    public function contact ()
    {
        $employeeModel = new EmployeeModel();
        
        // 1. Ambil Parameter GET untuk Filter dan Sort
        $active_position = $this->request->getGet('position') ?? 'all';
        $active_sort = $this->request->getGet('sort') ?? 'name_asc';
        
        // 2. Query Builder untuk Filter
        // Jika active_position bukan 'all', tambahkan klausa where
        if ($active_position !== 'all') {
            $employeeModel->where('position', $active_position);
        }
        
        // 3. Query Builder untuk Sorting
        switch ($active_sort) {
            case 'name_asc':
                $employeeModel->orderBy('name', 'ASC');
                break;
            case 'name_desc':
                $employeeModel->orderBy('name', 'DESC');
                break;
            case 'position_asc':
                $employeeModel->orderBy('position', 'ASC')->orderBy('name', 'ASC');
                break;
            case 'position_desc':
                $employeeModel->orderBy('position', 'DESC')->orderBy('name', 'ASC');
                break;
            default:
                // Default sorting: name_asc
                $employeeModel->orderBy('name', 'ASC');
                break;
        }

        // 4. Ambil Data Pegawai yang Sudah Di-Filter dan Di-Sort
        $data["employees"] = $employeeModel->findAll(); 
        
        // 5. Ambil Semua Jabatan Unik untuk Opsi Filter
        // Ini memastikan dropdown filter terisi dengan benar, terlepas dari hasil query utama.
        // Asumsi: Model memiliki method findUniquePositions() atau kita ambil dari semua data.
        $all_employees = $employeeModel->select('position')->distinct()->findAll();
        $unique_positions = array_column($all_employees, 'position');
        
        // 6. Siapkan Data untuk View
        $data["unique_positions"] = $unique_positions;
        $data["active_position"] = $active_position;
        $data["active_sort"] = $active_sort;
        
        // 7. Load View
        echo view ("contact", $data);
    }
    
    /**
     * Menampilkan halaman FAQ.
     */
    public function faqs ()
    {
        // membuat data untuk dikirim ke view
        $data['data_faqs']=[
            [
                'question'=>'Apa itu Codeigniter?',
                'answer'=>'Codeigniter adalah framework untuk membuat web'
            ],
            [
                'question'=>'Siapa yang membuat Codeiginter?',
                'answer'=>'CI awalnya dibuat oleh Ellislab'
            ],
            [
                'question'=>'Codeigniter versi berapakah yang digunakan pada tutoril ini?',
                'answer'=>'Codeigniter versi 4.0.4'
            ]
        ];

        // load view dengan data
        echo view("faqs", $data);

    }
    public function viewEmployeeDetail($id = null)
    {
        $employeeModel = new EmployeeModel();
        
        // Ambil data pegawai berdasarkan ID
        $employee = $employeeModel->find($id);

        // Jika pegawai tidak ditemukan, tampilkan error 404
        if (!$employee) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data['employee'] = $employee;

        // Load view detail pegawai
        return view('employee_detail', $data);
    }
}