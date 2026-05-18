<?php

namespace App\Controllers;

use App\Models\TahunAjaranModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $transaksiModel    = new TransaksiModel();
        $tahunAjaranModel  = new TahunAjaranModel();

        $bulanIni     = date('Y-m-01');
        $bulanIniEnd  = date('Y-m-t');

        $totalMasukBulan  = $transaksiModel->totalByJenis('masuk', [
            'tanggal_dari'   => $bulanIni,
            'tanggal_sampai' => $bulanIniEnd,
        ]);
        $totalKeluarBulan = $transaksiModel->totalByJenis('keluar', [
            'tanggal_dari'   => $bulanIni,
            'tanggal_sampai' => $bulanIniEnd,
        ]);

        $tahunAktif = $tahunAjaranModel->getAktif();
        $totalMasukTA  = 0;
        $totalKeluarTA = 0;
        if ($tahunAktif) {
            $totalMasukTA = $transaksiModel->totalByJenis('masuk', [
                'tahun_ajaran_id' => $tahunAktif['id'],
            ]);
            $totalKeluarTA = $transaksiModel->totalByJenis('keluar', [
                'tahun_ajaran_id' => $tahunAktif['id'],
            ]);
        }

        $semua = $transaksiModel->getTransaksi();
        $terbaru = array_slice(array_reverse($semua), 0, 5);

        // Grafik Bulan Ini: pemasukan & pengeluaran per hari.
        $chartBulan = $this->buildChartBulanIni($transaksiModel, $bulanIni, $bulanIniEnd);

        // Grafik Tahun Ajaran Aktif: pemasukan & pengeluaran per bulan (Juli-Juni).
        $chartTA = $this->buildChartTahunAjaran($transaksiModel, $tahunAktif);

        $data = [
            'title'             => 'Dashboard',
            'saldo'             => $transaksiModel->saldoTotal(),
            'totalMasukBulan'   => $totalMasukBulan,
            'totalKeluarBulan'  => $totalKeluarBulan,
            'tahunAktif'        => $tahunAktif,
            'totalMasukTA'      => $totalMasukTA,
            'totalKeluarTA'     => $totalKeluarTA,
            'transaksiTerbaru'  => $terbaru,
            'chartBulan'        => $chartBulan,
            'chartTA'           => $chartTA,
        ];

        return view('dashboard/index', $data);
    }

    /**
     * Susun data harian (label, masuk, keluar) untuk bulan berjalan.
     */
    protected function buildChartBulanIni(TransaksiModel $model, string $awal, string $akhir): array
    {
        $rows = $model->getTransaksi(['tanggal_dari' => $awal, 'tanggal_sampai' => $akhir]);
        $hari = (int) date('t', strtotime($awal));
        $masuk = array_fill(1, $hari, 0.0);
        $keluar = array_fill(1, $hari, 0.0);
        foreach ($rows as $r) {
            $d = (int) date('j', strtotime($r['tanggal']));
            if ($r['jenis'] === 'masuk') {
                $masuk[$d] += (float) $r['nominal'];
            } else {
                $keluar[$d] += (float) $r['nominal'];
            }
        }
        $labels = [];
        for ($i = 1; $i <= $hari; $i++) {
            $labels[] = (string) $i;
        }
        helper('format');
        return [
            'periode' => nama_bulan((int) date('n', strtotime($awal))) . ' ' . date('Y', strtotime($awal)),
            'labels'  => $labels,
            'masuk'   => array_values($masuk),
            'keluar'  => array_values($keluar),
        ];
    }

    /**
     * Susun data bulanan (Juli-Juni) untuk tahun ajaran aktif.
     */
    protected function buildChartTahunAjaran(TransaksiModel $model, ?array $ta): array
    {
        if (! $ta) {
            return ['nama' => null, 'labels' => [], 'masuk' => [], 'keluar' => []];
        }
        $labels = ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
        $masuk = [];
        $keluar = [];
        $tsMulai = strtotime($ta['tanggal_mulai']);
        for ($i = 0; $i < 12; $i++) {
            $a1 = date('Y-m-01', strtotime("+{$i} month", $tsMulai));
            $a2 = date('Y-m-t',  strtotime($a1));
            $masuk[]  = $model->totalByJenis('masuk',  ['tanggal_dari' => $a1, 'tanggal_sampai' => $a2]);
            $keluar[] = $model->totalByJenis('keluar', ['tanggal_dari' => $a1, 'tanggal_sampai' => $a2]);
        }
        return [
            'nama'   => $ta['nama'],
            'labels' => $labels,
            'masuk'  => $masuk,
            'keluar' => $keluar,
        ];
    }
}
