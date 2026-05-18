<?php
/**
 * Partial: Detail Transaksi per Kategori (per jenis: masuk/keluar).
 * Variabel yang dibutuhkan:
 *   $jenis       string  'masuk'|'keluar'
 *   $rekap       array   hasil rekapPerKategori (kategori_id, kategori_nama, total, jumlah)
 *   $detail      array   hasil groupByKategori [kid => ['nama','total','items'=>[...]]]
 *   $idPrefix    string  prefiks ID accordion (mis: 'pemasukan', 'pengeluaran')
 */
$isMasuk    = ($jenis === 'masuk');
$labelTitle = $isMasuk ? 'Pemasukan' : 'Pengeluaran';
$cssTotal   = $isMasuk ? 'nominal-masuk' : 'nominal-keluar';
?>
<div class="card shadow-sm border-0 mb-3">
    <div class="card-header bg-white">
        <strong>Detail Transaksi per Kategori &middot; <?= $labelTitle ?></strong>
    </div>
    <div class="card-body">
        <?php if (empty($rekap)) : ?>
            <div class="text-muted text-center py-3">Tidak ada transaksi <?= strtolower($labelTitle) ?>.</div>
        <?php else : ?>
            <div class="accordion" id="acc-<?= esc($idPrefix) ?>">
                <?php foreach ($rekap as $idx => $r) :
                    $kid       = (int) $r['kategori_id'];
                    $items     = $detail[$kid]['items'] ?? [];
                    $collapsed = $idx > 0;
                    $accId     = $idPrefix . '-' . $kid;
                ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $collapsed ? 'collapsed' : '' ?>"
                                    type="button" data-coreui-toggle="collapse"
                                    data-coreui-target="#col-<?= esc($accId) ?>"
                                    aria-expanded="<?= $collapsed ? 'false' : 'true' ?>">
                                <div class="d-flex justify-content-between w-100 me-3 flex-wrap gap-2">
                                    <span><?= esc($r['kategori_nama'] ?? '-') ?>
                                        <span class="badge bg-secondary-subtle text-secondary ms-1"><?= (int) $r['jumlah'] ?> trx</span>
                                    </span>
                                    <span class="<?= $cssTotal ?>"><?= rupiah($r['total']) ?></span>
                                </div>
                            </button>
                        </h2>
                        <div id="col-<?= esc($accId) ?>"
                             class="accordion-collapse collapse <?= $collapsed ? '' : 'show' ?>"
                             data-coreui-parent="#acc-<?= esc($idPrefix) ?>">
                            <div class="accordion-body p-0">
                                <table class="table table-sm table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:140px;">Tanggal</th>
                                            <th>Keterangan</th>
                                            <th class="text-end" style="width:160px;">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php if (empty($items)) : ?>
                                        <tr><td colspan="3" class="text-center text-muted py-2">-</td></tr>
                                    <?php else : foreach ($items as $it) : ?>
                                        <tr>
                                            <td><?= tanggal_id($it['tanggal']) ?></td>
                                            <td><?= esc($it['keterangan'] ?: '-') ?></td>
                                            <td class="text-end <?= $cssTotal ?>"><?= rupiah($it['nominal']) ?></td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
