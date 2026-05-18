<?php

namespace App\Controllers;

use App\Libraries\SimpleXlsxWriter;
use App\Models\TahunAjaranModel;
use App\Models\TransaksiModel;

class Laporan extends BaseController
{
    protected TransaksiModel $transaksiModel;
    protected TahunAjaranModel $tahunAjaranModel;

    public function __construct()
    {
        $this->transaksiModel   = new TransaksiModel();
        $this->tahunAjaranModel = new TahunAjaranModel();
    }

    public function bulanan()
    {
        $bulan = (int) ($this->request->getGet('bulan') ?: date('n'));
        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $awal  = sprintf('%04d-%02d-01', $tahun, $bulan);
        $akhir = date('Y-m-t', strtotime($awal));

        $filter = ['tanggal_dari' => $awal, 'tanggal_sampai' => $akhir];
        $rows   = array_reverse($this->transaksiModel->getTransaksi($filter));

        $totalMasuk  = $this->transaksiModel->totalByJenis('masuk', $filter);
        $totalKeluar = $this->transaksiModel->totalByJenis('keluar', $filter);
        $saldoAwal   = $this->transaksiModel->saldoSebelum($awal);
        $saldoAkhir  = $saldoAwal + $totalMasuk - $totalKeluar;

        // Detail per kategori untuk pemasukan & pengeluaran.
        $rekapMasuk  = $this->transaksiModel->rekapPerKategori('masuk',  $filter);
        $rekapKeluar = $this->transaksiModel->rekapPerKategori('keluar', $filter);
        $detailMasuk  = $this->groupByKategori($rows, 'masuk');
        $detailKeluar = $this->groupByKategori($rows, 'keluar');

        return view('laporan/bulanan', [
            'title'        => 'Laporan Bulanan',
            'rows'         => $rows,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'totalMasuk'   => $totalMasuk,
            'totalKeluar'  => $totalKeluar,
            'saldoAwal'    => $saldoAwal,
            'saldoAkhir'   => $saldoAkhir,
            'rekapMasuk'   => $rekapMasuk,
            'rekapKeluar'  => $rekapKeluar,
            'detailMasuk'  => $detailMasuk,
            'detailKeluar' => $detailKeluar,
        ]);
    }

    /**
     * Rekap Tahunan per Tahun Ajaran (Juli - Juni).
     */
    public function tahunan()
    {
        $list  = $this->tahunAjaranModel->orderBy('tanggal_mulai', 'DESC')->findAll();
        $aktif = $this->tahunAjaranModel->getAktif();
        $taId  = (int) ($this->request->getGet('tahun_ajaran_id') ?: ($aktif['id'] ?? 0));
        $ta    = $taId ? $this->tahunAjaranModel->find($taId) : null;

        $perBulan = [];
        $totalMasuk = $totalKeluar = $saldoAwal = $saldoAkhir = 0.0;

        if ($ta) {
            $awal   = $ta['tanggal_mulai'];
            $akhir  = $ta['tanggal_selesai'];
            $filter = ['tanggal_dari' => $awal, 'tanggal_sampai' => $akhir];

            $tsMulai = strtotime($awal);
            for ($i = 0; $i < 12; $i++) {
                $a1  = date('Y-m-01', strtotime("+{$i} month", $tsMulai));
                $a2  = date('Y-m-t',  strtotime($a1));
                $bln = (int) date('n', strtotime($a1));
                $thn = (int) date('Y', strtotime($a1));
                $perBulan[] = [
                    'bulan'  => $bln,
                    'tahun'  => $thn,
                    'masuk'  => $this->transaksiModel->totalByJenis('masuk',  ['tanggal_dari' => $a1, 'tanggal_sampai' => $a2]),
                    'keluar' => $this->transaksiModel->totalByJenis('keluar', ['tanggal_dari' => $a1, 'tanggal_sampai' => $a2]),
                ];
            }

            $totalMasuk  = $this->transaksiModel->totalByJenis('masuk', $filter);
            $totalKeluar = $this->transaksiModel->totalByJenis('keluar', $filter);
            $saldoAwal   = $this->transaksiModel->saldoSebelum($awal);
            $saldoAkhir  = $saldoAwal + $totalMasuk - $totalKeluar;
        }

        return view('laporan/tahunan', [
            'title'       => 'Rekap Tahunan',
            'tahunAjaran' => $list,
            'ta'          => $ta,
            'perBulan'    => $perBulan,
            'totalMasuk'  => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'saldoAwal'   => $saldoAwal,
            'saldoAkhir'  => $saldoAkhir,
        ]);
    }

    public function tahunAjaran()
    {
        $list   = $this->tahunAjaranModel->orderBy('tanggal_mulai', 'DESC')->findAll();
        $aktif  = $this->tahunAjaranModel->getAktif();
        $taId   = (int) ($this->request->getGet('tahun_ajaran_id') ?: ($aktif['id'] ?? 0));

        $ta = $taId ? $this->tahunAjaranModel->find($taId) : null;
        $totalMasuk = $totalKeluar = $saldoAwal = $saldoAkhir = 0.0;
        $rows = $rekapMasuk = $rekapKeluar = $detailMasuk = $detailKeluar = [];

        if ($ta) {
            $awal  = $ta['tanggal_mulai'];
            $akhir = $ta['tanggal_selesai'];
            $filter = ['tanggal_dari' => $awal, 'tanggal_sampai' => $akhir];

            $totalMasuk  = $this->transaksiModel->totalByJenis('masuk', $filter);
            $totalKeluar = $this->transaksiModel->totalByJenis('keluar', $filter);
            $saldoAwal   = $this->transaksiModel->saldoSebelum($awal);
            $saldoAkhir  = $saldoAwal + $totalMasuk - $totalKeluar;
            $rows        = array_reverse($this->transaksiModel->getTransaksi($filter));
            $rekapMasuk  = $this->transaksiModel->rekapPerKategori('masuk',  $filter);
            $rekapKeluar = $this->transaksiModel->rekapPerKategori('keluar', $filter);
            $detailMasuk  = $this->groupByKategori($rows, 'masuk');
            $detailKeluar = $this->groupByKategori($rows, 'keluar');
        }

        return view('laporan/tahun_ajaran', [
            'title'        => 'Laporan Tahun Ajaran',
            'tahunAjaran'  => $list,
            'ta'           => $ta,
            'rows'         => $rows,
            'totalMasuk'   => $totalMasuk,
            'totalKeluar'  => $totalKeluar,
            'saldoAwal'    => $saldoAwal,
            'saldoAkhir'   => $saldoAkhir,
            'rekapMasuk'   => $rekapMasuk,
            'rekapKeluar'  => $rekapKeluar,
            'detailMasuk'  => $detailMasuk,
            'detailKeluar' => $detailKeluar,
        ]);
    }

    public function exportBulanan()
    {
        $bulan = (int) ($this->request->getGet('bulan') ?: date('n'));
        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $awal  = sprintf('%04d-%02d-01', $tahun, $bulan);
        $akhir = date('Y-m-t', strtotime($awal));

        $filter = ['tanggal_dari' => $awal, 'tanggal_sampai' => $akhir];
        $rows   = array_reverse($this->transaksiModel->getTransaksi($filter));

        $totalMasuk  = $this->transaksiModel->totalByJenis('masuk', $filter);
        $totalKeluar = $this->transaksiModel->totalByJenis('keluar', $filter);
        $saldoAwal   = $this->transaksiModel->saldoSebelum($awal);
        $saldoAkhir  = $saldoAwal + $totalMasuk - $totalKeluar;
        $rekapMasuk  = $this->transaksiModel->rekapPerKategori('masuk', $filter);
        $rekapKeluar = $this->transaksiModel->rekapPerKategori('keluar', $filter);

        $xlsxRows = [];
        $merges = [];
        $periode = nama_bulan($bulan) . ' ' . $tahun;

        $this->addMergedRow($xlsxRows, $merges, 'Laporan Bulanan', 'title', 5);
        $this->addMergedRow($xlsxRows, $merges, $periode, 'subtitle', 5);
        $this->addMergedRow($xlsxRows, $merges, 'Dibuat: ' . tanggal_id(date('Y-m-d H:i:s'), true), 'subtitle', 5);
        $xlsxRows[] = [];
        $this->addSummaryRows($xlsxRows, $saldoAwal, $totalMasuk, $totalKeluar, $saldoAkhir);

        $this->addRekapRows($xlsxRows, $merges, 'Rekap Pemasukan', $rekapMasuk, 5);
        $this->addRekapRows($xlsxRows, $merges, 'Rekap Pengeluaran', $rekapKeluar, 5);
        $this->addDetailRows($xlsxRows, $merges, 'Detail Transaksi ' . $periode, $rows);

        $content = (new SimpleXlsxWriter())->render($xlsxRows, [
            'sheetName' => 'Bulanan',
            'columns' => [16, 16, 24, 42, 18],
            'merges' => $merges,
            'orientation' => 'landscape',
        ]);

        return $this->downloadXlsx('laporan-bulanan-' . $tahun . '-' . sprintf('%02d', $bulan) . '.xlsx', $content);
    }

    public function exportTahunan()
    {
        $aktif = $this->tahunAjaranModel->getAktif();
        $taId  = (int) ($this->request->getGet('tahun_ajaran_id') ?: ($aktif['id'] ?? 0));
        $ta    = $taId ? $this->tahunAjaranModel->find($taId) : null;

        if (! $ta) {
            return redirect()->to(site_url('laporan/tahunan'))->with('error', 'Pilih tahun ajaran untuk export laporan.');
        }

        $awal   = $ta['tanggal_mulai'];
        $akhir  = $ta['tanggal_selesai'];
        $filter = ['tanggal_dari' => $awal, 'tanggal_sampai' => $akhir];

        $perBulan = [];
        $tsMulai = strtotime($awal);
        for ($i = 0; $i < 12; $i++) {
            $a1  = date('Y-m-01', strtotime("+{$i} month", $tsMulai));
            $a2  = date('Y-m-t', strtotime($a1));
            $perBulan[] = [
                'bulan'  => (int) date('n', strtotime($a1)),
                'tahun'  => (int) date('Y', strtotime($a1)),
                'masuk'  => $this->transaksiModel->totalByJenis('masuk', ['tanggal_dari' => $a1, 'tanggal_sampai' => $a2]),
                'keluar' => $this->transaksiModel->totalByJenis('keluar', ['tanggal_dari' => $a1, 'tanggal_sampai' => $a2]),
            ];
        }

        $totalMasuk  = $this->transaksiModel->totalByJenis('masuk', $filter);
        $totalKeluar = $this->transaksiModel->totalByJenis('keluar', $filter);
        $saldoAwal   = $this->transaksiModel->saldoSebelum($awal);
        $saldoAkhir  = $saldoAwal + $totalMasuk - $totalKeluar;

        $xlsxRows = [];
        $merges = [];
        $periode = 'Tahun Ajaran ' . $ta['nama'] . ' (' . tanggal_id($awal) . ' s/d ' . tanggal_id($akhir) . ')';

        $this->addMergedRow($xlsxRows, $merges, 'Rekap Tahunan', 'title', 4);
        $this->addMergedRow($xlsxRows, $merges, $periode, 'subtitle', 4);
        $this->addMergedRow($xlsxRows, $merges, 'Dibuat: ' . tanggal_id(date('Y-m-d H:i:s'), true), 'subtitle', 4);
        $xlsxRows[] = [];
        $this->addSummaryRows($xlsxRows, $saldoAwal, $totalMasuk, $totalKeluar, $saldoAkhir);

        $xlsxRows[] = [];
        $this->addMergedRow($xlsxRows, $merges, 'Rekap per Bulan', 'section', 4);
        $xlsxRows[] = [
            ['value' => 'Bulan', 'style' => 'header'],
            ['value' => 'Pemasukan', 'style' => 'header'],
            ['value' => 'Pengeluaran', 'style' => 'header'],
            ['value' => 'Selisih', 'style' => 'header'],
        ];

        $sumM = 0.0;
        $sumK = 0.0;
        foreach ($perBulan as $row) {
            $m = (float) $row['masuk'];
            $k = (float) $row['keluar'];
            $sumM += $m;
            $sumK += $k;
            $xlsxRows[] = [
                ['value' => nama_bulan($row['bulan']) . ' ' . $row['tahun'], 'style' => 'cell'],
                ['value' => $m, 'style' => 'money', 'type' => 'number'],
                ['value' => $k, 'style' => 'money', 'type' => 'number'],
                ['value' => $m - $k, 'style' => 'money', 'type' => 'number'],
            ];
        }
        $xlsxRows[] = [
            ['value' => 'Total', 'style' => 'total'],
            ['value' => $sumM, 'style' => 'total', 'type' => 'number'],
            ['value' => $sumK, 'style' => 'total', 'type' => 'number'],
            ['value' => $sumM - $sumK, 'style' => 'total', 'type' => 'number'],
        ];

        $content = (new SimpleXlsxWriter())->render($xlsxRows, [
            'sheetName' => 'Tahunan',
            'columns' => [24, 20, 20, 20],
            'merges' => $merges,
            'orientation' => 'portrait',
        ]);

        return $this->downloadXlsx('laporan-tahunan-' . $this->slug($ta['nama']) . '.xlsx', $content);
    }

    public function exportTahunAjaran()
    {
        $aktif = $this->tahunAjaranModel->getAktif();
        $taId  = (int) ($this->request->getGet('tahun_ajaran_id') ?: ($aktif['id'] ?? 0));
        $ta    = $taId ? $this->tahunAjaranModel->find($taId) : null;

        if (! $ta) {
            return redirect()->to(site_url('laporan/tahun-ajaran'))->with('error', 'Pilih tahun ajaran untuk export laporan.');
        }

        $awal  = $ta['tanggal_mulai'];
        $akhir = $ta['tanggal_selesai'];
        $filter = ['tanggal_dari' => $awal, 'tanggal_sampai' => $akhir];

        $totalMasuk  = $this->transaksiModel->totalByJenis('masuk', $filter);
        $totalKeluar = $this->transaksiModel->totalByJenis('keluar', $filter);
        $saldoAwal   = $this->transaksiModel->saldoSebelum($awal);
        $saldoAkhir  = $saldoAwal + $totalMasuk - $totalKeluar;
        $rows        = array_reverse($this->transaksiModel->getTransaksi($filter));
        $rekapMasuk  = $this->transaksiModel->rekapPerKategori('masuk', $filter);
        $rekapKeluar = $this->transaksiModel->rekapPerKategori('keluar', $filter);

        $xlsxRows = [];
        $merges = [];
        $periode = $ta['nama'] . ' (' . tanggal_id($awal) . ' s/d ' . tanggal_id($akhir) . ')';

        $this->addMergedRow($xlsxRows, $merges, 'Laporan Tahun Ajaran', 'title', 5);
        $this->addMergedRow($xlsxRows, $merges, $periode, 'subtitle', 5);
        $this->addMergedRow($xlsxRows, $merges, 'Dibuat: ' . tanggal_id(date('Y-m-d H:i:s'), true), 'subtitle', 5);
        $xlsxRows[] = [];
        $this->addSummaryRows($xlsxRows, $saldoAwal, $totalMasuk, $totalKeluar, $saldoAkhir);

        $this->addRekapRows($xlsxRows, $merges, 'Rekap Pemasukan', $rekapMasuk, 5);
        $this->addRekapRows($xlsxRows, $merges, 'Rekap Pengeluaran', $rekapKeluar, 5);
        $this->addDetailRows($xlsxRows, $merges, 'Detail Transaksi Tahun Ajaran ' . $ta['nama'], $rows);

        $content = (new SimpleXlsxWriter())->render($xlsxRows, [
            'sheetName' => 'Tahun Ajaran',
            'columns' => [16, 16, 24, 42, 18],
            'merges' => $merges,
            'orientation' => 'landscape',
        ]);

        return $this->downloadXlsx('laporan-tahun-ajaran-' . $this->slug($ta['nama']) . '.xlsx', $content);
    }

    private function addSummaryRows(array &$rows, float $saldoAwal, float $totalMasuk, float $totalKeluar, float $saldoAkhir): void
    {
        $rows[] = [
            ['value' => 'Ringkasan', 'style' => 'section'],
            ['value' => 'Nominal', 'style' => 'section'],
        ];
        $rows[] = [['value' => 'Saldo Awal', 'style' => 'cell'], ['value' => $saldoAwal, 'style' => 'money', 'type' => 'number']];
        $rows[] = [['value' => 'Pemasukan', 'style' => 'cell'], ['value' => $totalMasuk, 'style' => 'money', 'type' => 'number']];
        $rows[] = [['value' => 'Pengeluaran', 'style' => 'cell'], ['value' => $totalKeluar, 'style' => 'money', 'type' => 'number']];
        $rows[] = [['value' => 'Saldo Akhir', 'style' => 'total'], ['value' => $saldoAkhir, 'style' => 'total', 'type' => 'number']];
    }

    private function addRekapRows(array &$rows, array &$merges, string $title, array $rekap, int $columnCount): void
    {
        $rows[] = [];
        $this->addMergedRow($rows, $merges, $title, 'section', $columnCount);
        $rows[] = [
            ['value' => 'Kategori', 'style' => 'header'],
            ['value' => 'Jumlah Transaksi', 'style' => 'header'],
            ['value' => 'Total', 'style' => 'header'],
        ];

        if ($rekap === []) {
            $rows[] = [
                ['value' => 'Tidak ada transaksi.', 'style' => 'cell'],
                ['value' => '', 'style' => 'cell'],
                ['value' => 0, 'style' => 'money', 'type' => 'number'],
            ];
            return;
        }

        $total = 0.0;
        foreach ($rekap as $row) {
            $nominal = (float) ($row['total'] ?? 0);
            $total += $nominal;
            $rows[] = [
                ['value' => $row['kategori_nama'] ?? '-', 'style' => 'cell'],
                ['value' => (float) ($row['jumlah'] ?? 0), 'style' => 'cell', 'type' => 'number'],
                ['value' => $nominal, 'style' => 'money', 'type' => 'number'],
            ];
        }
        $rows[] = [
            ['value' => 'Total', 'style' => 'total'],
            ['value' => '', 'style' => 'total'],
            ['value' => $total, 'style' => 'total', 'type' => 'number'],
        ];
    }

    private function addDetailRows(array &$rows, array &$merges, string $title, array $transaksi): void
    {
        $rows[] = [];
        $this->addMergedRow($rows, $merges, $title, 'section', 5);
        $rows[] = [
            ['value' => 'Tanggal', 'style' => 'header'],
            ['value' => 'Jenis', 'style' => 'header'],
            ['value' => 'Kategori', 'style' => 'header'],
            ['value' => 'Keterangan', 'style' => 'header'],
            ['value' => 'Nominal', 'style' => 'header'],
        ];

        if ($transaksi === []) {
            $rows[] = [
                ['value' => 'Tidak ada transaksi.', 'style' => 'cell'],
                ['value' => '', 'style' => 'cell'],
                ['value' => '', 'style' => 'cell'],
                ['value' => '', 'style' => 'cell'],
                ['value' => 0, 'style' => 'money', 'type' => 'number'],
            ];
            return;
        }

        foreach ($transaksi as $row) {
            $rows[] = [
                ['value' => tanggal_id($row['tanggal']), 'style' => 'cell'],
                ['value' => $row['jenis'] === 'masuk' ? 'Pemasukan' : 'Pengeluaran', 'style' => 'cell'],
                ['value' => $row['kategori_nama'] ?? '-', 'style' => 'cell'],
                ['value' => $row['keterangan'] ?? '', 'style' => 'cell'],
                ['value' => (float) $row['nominal'], 'style' => 'money', 'type' => 'number'],
            ];
        }
    }

    private function addMergedRow(array &$rows, array &$merges, string $text, string $style, int $columnCount): void
    {
        $rowNumber = count($rows) + 1;
        $row = [['value' => $text, 'style' => $style]];
        for ($i = 1; $i < $columnCount; $i++) {
            $row[] = '';
        }

        $rows[] = $row;
        $lastColumn = chr(64 + $columnCount);
        $merges[] = 'A' . $rowNumber . ':' . $lastColumn . $rowNumber;
    }

    private function downloadXlsx(string $filename, string $content)
    {
        return $this->response
            ->download($filename, $content)
            ->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    private function slug(string $value): string
    {
        $slug = strtolower((string) preg_replace('/[^A-Za-z0-9]+/', '-', $value));
        return trim($slug, '-') ?: 'laporan';
    }

    /**
     * Kelompokkan transaksi per kategori untuk satu jenis.
     * Mengembalikan array: [kategori_id => ['nama' => ..., 'total' => ..., 'items' => [...]]].
     */
    protected function groupByKategori(array $rows, string $jenis): array
    {
        $groups = [];
        foreach ($rows as $r) {
            if ($r['jenis'] !== $jenis) {
                continue;
            }
            $kid = (int) $r['kategori_id'];
            if (! isset($groups[$kid])) {
                $groups[$kid] = [
                    'nama'  => $r['kategori_nama'] ?? '-',
                    'total' => 0.0,
                    'items' => [],
                ];
            }
            $groups[$kid]['total'] += (float) $r['nominal'];
            $groups[$kid]['items'][] = $r;
        }
        uasort($groups, static fn ($a, $b) => $b['total'] <=> $a['total']);
        return $groups;
    }
}
