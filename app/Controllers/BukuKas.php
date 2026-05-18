<?php

namespace App\Controllers;

use App\Models\TahunAjaranModel;
use App\Models\TransaksiModel;

class BukuKas extends BaseController
{
    public function index()
    {
        $transaksiModel   = new TransaksiModel();
        $tahunAjaranModel = new TahunAjaranModel();

        $filter = [
            'tanggal_dari'    => $this->request->getGet('tanggal_dari'),
            'tanggal_sampai'  => $this->request->getGet('tanggal_sampai'),
            'tahun_ajaran_id' => $this->request->getGet('tahun_ajaran_id'),
        ];

        $items = $transaksiModel->getTransaksi($filter);

        // Hitung saldo awal sebelum tanggal_dari (jika ada).
        $saldoAwal = 0.0;
        if (! empty($filter['tanggal_dari'])) {
            $saldoAwal = $transaksiModel->saldoSebelum($filter['tanggal_dari']);
        }

        $saldoBerjalan = $saldoAwal;
        $totalMasuk    = 0.0;
        $totalKeluar   = 0.0;
        $rows          = [];
        foreach ($items as $row) {
            $debit  = $row['jenis'] === 'masuk' ? (float) $row['nominal'] : 0.0;
            $kredit = $row['jenis'] === 'keluar' ? (float) $row['nominal'] : 0.0;
            $saldoBerjalan += $debit - $kredit;
            $totalMasuk    += $debit;
            $totalKeluar   += $kredit;

            $row['debit']  = $debit;
            $row['kredit'] = $kredit;
            $row['saldo']  = $saldoBerjalan;
            $rows[]        = $row;
        }

        // Saldo dihitung secara kronologis (ASC), namun ditampilkan terbaru di atas (DESC).
        $rows = array_reverse($rows);

        return view('buku_kas/index', [
            'title'        => 'Buku Kas',
            'rows'         => $rows,
            'saldoAwal'    => $saldoAwal,
            'saldoAkhir'   => $saldoBerjalan,
            'totalMasuk'   => $totalMasuk,
            'totalKeluar'  => $totalKeluar,
            'filter'       => $filter,
            'tahunAjaran'  => $tahunAjaranModel->orderBy('tanggal_mulai', 'DESC')->findAll(),
        ]);
    }
}
