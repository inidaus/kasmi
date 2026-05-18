<?php
/**
 * Partial: Footer cetak A4 berisi tanda tangan Bendahara & Kepala Sekolah.
 * Variabel opsional:
 *   $tempat string  Nama tempat/kota (default kosong)
 */
$tempat = $tempat ?? 'Sidoarjo';
?>
<div class="print-only print-footer" style="margin-top:32px; page-break-inside: avoid;">
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:50%;">&nbsp;</td>
            <td style="width:50%; text-align:center; font-size:13px;">
                <?= $tempat ? esc($tempat) . ', ' : '' ?><?= tanggal_id(date('Y-m-d')) ?>
            </td>
        </tr>
        <tr>
            <td style="width:50%; text-align:center; vertical-align:top; font-size:13px; padding-top:4px;">
                <div>Mengetahui,</div>
                <div>Kepala Sekolah</div>
                <div style="height:80px;">&nbsp;</div>
                <div style="font-weight:bold; text-decoration:underline; min-width:220px; display:inline-block;">
                    Dewi Khusniyah, S. Pdi
                </div>
            </td>
            <td style="width:50%; text-align:center; vertical-align:top; font-size:13px; padding-top:4px;">
                <div>Bendahara,</div>
                <div>&nbsp;</div>
                <div style="height:80px;">&nbsp;</div>
                <div style="font-weight:bold; text-decoration:underline; min-width:220px; display:inline-block;">
                    Amirotul Mu'minah, S. E
                </div>
            </td>
        </tr>
    </table>
</div>
