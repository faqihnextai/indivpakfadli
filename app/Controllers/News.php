<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
	public function index()
	{
		// buat object model $news
		$news = new NewsModel();

		/*
		 siapkan data untuk dikirim ke view dengan nama $newses
		 dan isi datanya dengan news yang sudah terbit
		*/
		$data['newses'] = $news->where('status', 'published')->findAll();

		// kirim data ke view
		echo view('news', $data);
	}

	//------------------------------------------------------------

	public function viewNewsBySlug($slug)
	{
		$news = new \App\Models\NewsModel();

		// Ambil data berdasarkan slug dan status 'published'
		$data['news'] = $news->where([
			'slug' => $slug,
			'status' => 'published'
		])->first();

		// Tampilkan 404 error jika data tidak ditemukan (misalnya: slug salah atau belum dipublikasikan)
		if (!$data['news']) {
			// Logika ini penting untuk menangani 404
			throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Cannot find the CV History entry: ' . $slug);
		}

		// Asumsi: View detail CV disimpan di 'cv_detail' atau 'news_detail'
		return view('cv_detail', $data);
	}
}
