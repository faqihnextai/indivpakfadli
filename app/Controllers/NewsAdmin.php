<?php namespace App\Controllers;

use \App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class NewsAdmin extends BaseController
{
	public function index()
	{
        $news = new NewsModel();
        $data['newses'] = $news->findAll();
		echo view('admin_list_news', $data);
    }
    //--------------------------------------------------------------------------
        public function preview($id)
	{
		$news = new NewsModel();
		$data['news'] = $news->where('id', $id)->first();
		
		if(!$data['news']){
			throw PageNotFoundException::forPageNotFound();
		}
		echo view('news_detail', $data);
    }
    //--------------------------------------------------------------------------
      public function create()
    {
        // 1. Ambil instance validasi
        $validation = \Config\Services::validation();
        $newsModel = new \App\Models\NewsModel();

        // 2. Tentukan aturan validasi
        $validation->setRules([
            'title' => [
                'rules'  => 'required|min_length[5]|is_unique[news.title]',
                'errors' => [
                    'required' => 'Judul Riwayat harus diisi.',
                    'min_length' => 'Judul minimal 5 karakter.',
                    'is_unique' => 'Judul ini sudah ada dalam arsip.',
                ],
            ],
            // Aturan opsional untuk gambar yang diunggah
            'image' => [
                'rules' => 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'max_size' => 'Ukuran file gambar maksimal 2MB.',
                    'is_image' => 'File yang diunggah harus berupa gambar.',
                    'mime_in'  => 'Format gambar harus JPG, PNG, atau WEBP.',
                ],
            ],
            'content' => 'required',
            'status' => 'required',
        ]);

        // 3. Jalankan validasi
        $isDataValid = $validation->withRequest($this->request)->run();

        // 4. Jika data valid, simpan ke database
        if ($isDataValid) {
            
            $file = $this->request->getFile('image');
            $imageName = '';

            // --- Logika Unggah Gambar ---
            if ($file && $file->isValid() && !$file->hasMoved()) {
                
                // Ambil nama file acak yang unik
                $newName = $file->getRandomName(); 
                
                // Pindahkan file ke direktori public/images/riwayat/
                // Pastikan folder ini ada dan memiliki izin tulis (write permission)
                $file->move(ROOTPATH . 'public/images/riwayat', $newName);
                
                $imageName = 'images/riwayat/' . $newName; 
            }
            // --- Akhir Logika Unggah Gambar ---
            
            // Siapkan data untuk disimpan, termasuk nama gambar
            $newsModel->insert([
                "title"   => $this->request->getPost('title'),
                "content" => $this->request->getPost('content'),
                "status"  => $this->request->getPost('status'),
                "image"   => $imageName, // Simpan nama file gambar
                "slug"    => url_title($this->request->getPost('title'), '-', TRUE)
            ]);
            
            // Redirect ke halaman daftar riwayat
            session()->setFlashdata('success', 'Riwayat/Pencapaian berhasil diarsipkan.');
            return redirect()->to(base_url('admin/news')); 
        }
        
        // Tampilkan kembali form create jika validasi gagal
        // Data input sebelumnya (Post) akan tersedia di sini
        $data['validation'] = $validation;
        return view('admin_create_news', $data);
    }

    //--------------------------------------------------------------------------

    public function edit($id)
    {
        // ambil artikel yang akan diedit
        $news = new NewsModel();
        $data['news'] = $news->where('id', $id)->first();
        
        // lakukan validasi data artikel
        $validation =  \Config\Services::validation();
        $validation->setRules([
            'id' => 'required',
            'title' => 'required'
        ]);
        $isDataValid = $validation->withRequest($this->request)->run();
        // jika data vlid, maka simpan ke database
        if($isDataValid){
            $news->update($id, [
                "title" => $this->request->getPost('title'),
                "content" => $this->request->getPost('content'),
                "status" => $this->request->getPost('status')
            ]);
            return redirect('admin/news');
        }

        // tampilkan form edit
        echo view('admin_edit_news', $data);
    }

    //--------------------------------------------------------------------------

	public function delete($id){
        $news = new NewsModel();
        $news->delete($id);
        return redirect('admin/news');
    }
}