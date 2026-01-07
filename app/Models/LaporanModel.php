<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table = 'laporan';

    // LAPORAN BULANAN
    public function laporanBulanan()
    {
        return $this->db->query("
            SELECT 
                MONTH(tanggal) AS bulan,
                SUM(total) AS total_penjualan
            FROM laporan
            GROUP BY MONTH(tanggal)
            ORDER BY bulan ASC
        ")->getResultArray();
    }

    // PRODUK TERLARIS
    public function produkTerlaris()
    {
        return $this->db->query("
            SELECT 
                barang.nama_barang,
                SUM(laporan.jumlah) AS total_terjual
            FROM laporan
            JOIN barang ON barang.id_barang = laporan.id_barang
            GROUP BY laporan.id_barang
            ORDER BY total_terjual DESC
        ")->getResultArray();
    }
}
