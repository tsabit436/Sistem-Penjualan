<?php

namespace App\Models;

use CodeIgniter\Model;

class Barangmodel extends Model
{
    // ==============================
    // NAMA TABEL DI DATABASE
    // ==============================
    protected $table = 'barang';

    // ==============================
    // PRIMARY KEY TABEL
    // ==============================
    protected $primaryKey = 'id_barang';

    // ==============================
    // FIELD YANG BOLEH DIISI (INSERT & UPDATE)
    // ==============================
    protected $allowedFields = [
        'nama_barang', // Nama barang
        'harga',       // Harga barang
        'stok'         // Stok barang
    ];
}

