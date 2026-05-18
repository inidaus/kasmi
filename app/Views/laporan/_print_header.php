<?php
/**
 * Partial: Header cetak A4 (kop surat MI Wachid Hasjim).
 * Variabel:
 *   $judul    string  Judul laporan (mis. "Laporan Bulanan")
 *   $periode  string  Keterangan periode (mis. "Juli 2025")
 */
$kopColor = '#0a5d2e';
?>
<div class="print-only print-header">
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:120px; vertical-align:middle; text-align:center; padding-right:8px;">
                <img src="<?= base_url('assets/img/logomi.png') ?>" alt="Logo"
                     style="width:110px; height:110px; object-fit:contain;">
            </td>
            <td style="vertical-align:middle; text-align:center; font-family: 'Times New Roman', Times, serif; color: <?= $kopColor ?>;">
                <div style="font-size:16pt; font-weight:bold; letter-spacing:.5px; line-height:1.15;">LEMBAGA PENDIDIKAN MA&rsquo;ARIF NU</div>
                <div style="font-size:20pt; font-weight:bold; letter-spacing:.5px; line-height:1.1;">MADRASAH IBTIDAIYAH WACHID HASJIM</div>
                <div style="font-size:14pt; font-weight:bold; letter-spacing:.5px; line-height:1.2;">SEDATIGEDE &ndash; SEDATI &ndash; SIDOARJO</div>
                <div style="font-size:14pt; font-weight:bold; letter-spacing:.5px; line-height:1.2;">TERAKREDITASI A</div>
                <div style="font-size:10.5pt; color:#000; font-weight:normal; line-height:1.3; margin-top:2px;">
                    Jl. H. Syukur 04 Sedatigede Kec. Sedati Kab. Sidoarjo 61253
                </div>
                <div style="font-size:10.5pt; color:#000; font-weight:normal; line-height:1.3;">
                    Telp. 031-8687488 | email : wachid.hasjim@yahoo.com | website : https://miwahasedati.sch.id
                </div>
            </td>
        </tr>
    </table>
    <!--<div style="border-top:2px solid #000; border-bottom:1px solid #000; height:3px; margin:2px 0 8px;"></div>-->
    <div style="border-top:2px solid #333; border-bottom:1px solid #999; height:4px; margin:4px 0 10px;"></div>
    <div style="text-align:center; font-family: 'Times New Roman', Times, serif; color:#000;">
        <div style="font-size:13pt; font-weight:bold;">Manajemen KAS MI Wachid Hasjim</div>
        <div style="font-size:14pt; font-weight:bold; text-decoration:underline; text-transform:uppercase; margin-top:2px;">
            <?= esc($judul ?? 'Laporan') ?>
        </div>
        <?php if (! empty($periode)) : ?>
            <div style="font-size:11.5pt; margin-top:2px;">Periode : <?= esc($periode) ?></div>
        <?php endif; ?>
    </div>
    <div style="height:8px;"></div>
</div>
