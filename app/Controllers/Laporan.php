<?php

namespace App\Controllers;

use App\Models\LaporanModel;

class Laporan extends BaseController
{
    protected $laporanModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Laporan Penjualan',
            'bulanan' => $this->laporanModel->laporanBulanan(),
            'terlaris'=> $this->laporanModel->produkTerlaris()
        ];

        return view('laporan_index', $data);
    }

    public function pdf()
{
    $data = [
        'bulanan'  => $this->laporanModel->laporanBulanan(),
        'terlaris' => $this->laporanModel->produkTerlaris()
    ];

    $html = view('laporan_pdf', $data);

    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // ⬇️ INI YANG PENTING
    $dompdf->stream(
        'laporan.pdf',
        ['Attachment' => true] // TRUE = DOWNLOAD
    );
}

}
