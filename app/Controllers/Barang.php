<?php

namespace App\Controllers;

// Memanggil Model Barang
use App\Models\Barangmodel;

class Barang extends BaseController
{
    // Property untuk menyimpan instance model
    protected $barangModel;

    // Constructor → dijalankan otomatis saat controller dipanggil
    public function __construct()
    {
        // Membuat objek model Barang
        $this->barangModel = new Barangmodel();
    }

    // ==============================
    // MENAMPILKAN DATA BARANG
    // URL: /barang
    // ==============================
    public function index()
    {
        // Judul halaman
        $data['title'] = 'Data Barang';

        // Mengambil semua data barang dari database
        $data['barang'] = $this->barangModel->findAll();

        // Menampilkan view barang_index
        return view('barang_index', $data);
    }

    // ==============================
    // FORM TAMBAH BARANG
    // URL: /barang/create
    // ==============================
    public function create()
    {
        // Menampilkan form tambah barang
        return view('barang_create');
    }

    // ==============================
    // SIMPAN DATA BARANG BARU
    // Method: POST
    // ==============================
    public function store()
    {
        // Menyimpan data yang dikirim dari form
        $this->barangModel->insert([
            'nama_barang' => $this->request->getPost('nama_barang'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
        ]);

        // Redirect kembali ke halaman data barang
        return redirect()->to('/barang');
    }

    // ==============================
    // FORM EDIT BARANG
    // URL: /barang/edit/{id}
    // ==============================
    public function edit($id)
    {
        // Mengambil data barang berdasarkan ID
        $data['barang'] = $this->barangModel->find($id);

        // Menampilkan form edit barang
        return view('barang_edit', $data);
    }

    // ==============================
    // UPDATE DATA BARANG
    // Method: POST
    // ==============================
    public function update($id)
    {
        // Update data barang berdasarkan ID
        $this->barangModel->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
        ]);

        // Redirect kembali ke halaman data barang
        return redirect()->to('/barang');
    }

    // ==============================
    // HAPUS DATA BARANG
    // URL: /barang/delete/{id}
    // ==============================
    public function delete($id)
    {
        // Menghapus data barang berdasarkan ID
        $this->barangModel->delete($id);

        // Redirect kembali ke halaman data barang
        return redirect()->to('/barang');
    }
}
