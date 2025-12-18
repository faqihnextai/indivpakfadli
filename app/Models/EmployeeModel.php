<?php
namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table      = 'employees'; // Ganti 'employees' dengan nama tabel pegawai Anda
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    
    // Field yang diizinkan untuk diisi: name, position, bio, contact, photo_url
    protected $allowedFields = ['name', 'position', 'bio', 'contact', 'photo_url']; 
    
    // Tambahkan konfigurasi Timestamps untuk audit log
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}