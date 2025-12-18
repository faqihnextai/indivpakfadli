<?php namespace App\Controllers;

use App\Models\EmployeeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class EmployeeAdmin extends BaseController
{
    protected $employeeModel;

    // Pastikan admin sudah terotentikasi sebelum menjalankan fungsi ini (jika ada middleware)
    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    /**
     * Tampilkan daftar semua pegawai di admin dengan fitur Filter dan Sort.
     */
    public function index()
    {
        $employeeModel = $this->employeeModel;
        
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
        $all_positions_data = $employeeModel->select('position')->distinct()->findAll();
        $unique_positions = array_column($all_positions_data, 'position');
        
        // 6. Siapkan Data untuk View
        $data["unique_positions"] = $unique_positions;
        $data["active_position"] = $active_position;
        $data["active_sort"] = $active_sort;

        // Asumsi: Anda menggunakan admin_list_employees.php sebagai view utama
        return view('admin_list_employees', $data); 
    }

    // Tampilkan form tambah pegawai & proses POST
    public function create()
    {
        $data = [];
        $validation = \Config\Services::validation();

        if ($this->request->getPost()) {
            
            // Aturan validasi
            $validation->setRules([
                'name' => 'required|min_length[3]',
                'position' => 'required',
                'contact' => 'required|valid_email',
                'photo' => [
                    'rules' => 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]',
                    'errors' => ['max_size' => 'Ukuran file gambar maksimal 2MB.', 'is_image' => 'File harus gambar.']
                ],
            ]);

            if ($validation->withRequest($this->request)->run()) {
                $file = $this->request->getFile('photo');
                $photoUrl = '';

                // Logika Unggah Foto
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName(); 
                    // Pindahkan ke public/images/employees
                    $file->move(ROOTPATH . 'public/images/employees', $newName); 
                    $photoUrl = 'images/employees/' . $newName; 
                }
                
                $this->employeeModel->insert([
                    'name'      => $this->request->getPost('name'),
                    'position'  => $this->request->getPost('position'),
                    'contact'   => $this->request->getPost('contact'),
                    'bio'       => $this->request->getPost('bio'),
                    'photo_url' => $photoUrl,
                ]);
                
                session()->setFlashdata('success', 'Biodata pegawai berhasil ditambahkan.');
                return redirect()->to(base_url('admin/employee'));
            } else {
                $data['validation'] = $validation;
            }
        }
        
        // Ganti dengan nama view yang benar jika Anda menggunakan struktur folder (misal: 'admin/employee/create')
        return view('admin_create_employee', $data);
    }

    // Tampilkan form edit pegawai & proses POST
    public function edit($id)
    {
        $employee = $this->employeeModel->find($id);

        if (!$employee) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data['employee'] = $employee;
        $validation = \Config\Services::validation();

        if ($this->request->getPost()) {
            $validation->setRules([
                'name' => 'required|min_length[3]',
                'position' => 'required',
                'contact' => 'required|valid_email',
                'photo' => [
                    'rules' => 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]',
                    'errors' => ['max_size' => 'Ukuran file gambar maksimal 2MB.', 'is_image' => 'File harus gambar.']
                ],
            ]);
            
            if ($validation->withRequest($this->request)->run()) {
                $file = $this->request->getFile('photo');
                $photoUrl = $employee['photo_url']; 

                // Logika Unggah Foto Baru
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    // Opsional: hapus file lama
                    if (!empty($employee['photo_url']) && file_exists(ROOTPATH . 'public/' . $employee['photo_url'])) {
                        unlink(ROOTPATH . 'public/' . $employee['photo_url']);
                    }
                    
                    $newName = $file->getRandomName(); 
                    $file->move(ROOTPATH . 'public/images/employees', $newName);
                    $photoUrl = 'images/employees/' . $newName; 
                }
                
                $this->employeeModel->update($id, [
                    'name'      => $this->request->getPost('name'),
                    'position'  => $this->request->getPost('position'),
                    'contact'   => $this->request->getPost('contact'),
                    'bio'       => $this->request->getPost('bio'),
                    'photo_url' => $photoUrl,
                ]);
                
                session()->setFlashdata('success', 'Biodata pegawai berhasil diperbarui.');
                return redirect()->to(base_url('admin/employee'));
            } else {
                $data['validation'] = $validation;
            }
        }
        
        // Ganti dengan nama view yang benar jika Anda menggunakan struktur folder (misal: 'admin/employee/edit')
        return view('admin_edit_employee', $data);
    }

    // Hapus pegawai
    public function delete($id)
    {
        // Ambil dan hapus file foto terkait
        $employee = $this->employeeModel->find($id);
        if ($employee) {
            if (!empty($employee['photo_url']) && file_exists(ROOTPATH . 'public/' . $employee['photo_url'])) {
                unlink(ROOTPATH . 'public/' . $employee['photo_url']);
            }
        }
        
        $this->employeeModel->delete($id);
        session()->setFlashdata('success', 'Biodata pegawai berhasil dihapus.');
        return redirect()->to(base_url('admin/employee'));
    }
}