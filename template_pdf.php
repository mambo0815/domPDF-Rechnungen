<?php
// Alle POST-Werte automatisch übernehmen
$data = $_POST;
?>

<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">

<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
.meta th, .meta td { padding:2px; }
.company { font-size: 12px; margin-bottom:20px; }
.footer-table { width:100%; font-size:10px; margin-top:40px; }
.table-td-25 { width:25%; }
#footer { position: fixed; bottom: 0; }
</style>

</head>
<body>

<header>

    <div class="company">
        <div class="smaller"><?= $data['klinik_klein'] ?></div>

        <div style="font-weight:bold;">
            <?= nl2br(htmlspecialchars($data['empfaenger_name'])) ?><br>
            <?= nl2br(htmlspecialchars($data['empfaenger_adresse'])) ?><br>
            <?= nl2br(htmlspecialchars($data['empfaenger_land'])) ?><br>
        </div>
    </div>

    <?php if (!empty($data['logo_path'])): ?>
        <img src="file://<?= $data['logo_path'] ?>" style="width:50%;">
    <?php endif; ?>


    <table class="meta" cellpadding="0" cellspacing="0">
        <tr><th><?= $data['arzt1'] ?></th></tr>
        <tr><th><?= $data['arzt2'] ?></th></tr>
        <tr><td colspan="2" style="font-size:10px;"><?= $data['arzt_info'] ?></td></tr>

        <tr><td style="padding-top:15px;"></td></tr>

        <tr><td>Rechnungs-Nr.</td><td><?= $data['rechnungs_nr'] ?></td></tr>
        <tr><td>Rechnungsdatum</td><td><?= $data['rechnungs_datum'] ?></td></tr>
        <tr><td>Lieferdatum</td><td><?= $data['liefer_datum'] ?></td></tr>
        <tr><td>Kundennummer</td><td><?= $data['kunden_nr'] ?></td></tr>
    </table>

</header>

<footer>
    <table class="footer-table">
        <tr>
            <td></td><td></td><td></td>
            <td style="background-color:#8a1b69ff; height:5px;"></td>
        </tr>

        <tr>
            <td>ESeins Privatklinik</td>
            <td>Telefon <?= $data['telefon'] ?></td>
            <td>E-Mail <?= $data['email'] ?></td>
            <td><?= $data['bank_name'] ?></td>
        </tr>

        <tr>
            <td>Eisenbahnstraße 1, 04315 Leipzig</td>
            <td>Fax <?= $data['fax'] ?></td>
            <td>Internet <?= $data['webseite'] ?></td>
            <td>IBAN <?= $data['iban'] ?></td>
        </tr>

        <tr>
            <td></td><td></td><td></td>
            <td>BIC <?= $data['bic'] ?></td>
        </tr>
    </table>
</footer>

</body>
</html>
