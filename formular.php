<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>PDF Formular</title>

    <style>
        body { font-family: Arial; max-width: 700px; margin:auto; }
        .form-control {
            display:block; width:100%; padding:8px; margin-bottom:15px; font-size:14px;
        }
    </style>
</head>
<body>

<h2>Rechnungsdaten eingeben</h2>

<form action="generate_pdf.php" method="POST" enctype="multipart/form-data">

    <h3>Logo Upload</h3>
    <input type="file" name="logo_file" class="form-control" accept="image/*">

    <h3>Adressdaten</h3>
    <input class="form-control" name="empfaenger_name" placeholder="Herrn XXX">
    <input class="form-control" name="empfaenger_adresse" placeholder="04347 Leipzig">
    <input class="form-control" name="empfaenger_land" placeholder="Deutschland">

    <h3>Klinikdaten</h3>
    <input class="form-control" name="klinik_klein" value="ESeins Privatklinik • Eisenbahnstraße 1 • 04315 Leipzig">
    <input class="form-control" name="logo_url" value="http://localhost/WBG-564/assets/Logo_ESeins_RGB.png">

    <h3>Ärzte</h3>
    <input class="form-control" name="arzt1" value="Dr. Sébastien Glasser">
    <input class="form-control" name="arzt2" value="Dr. Jan-Michael Rundic">
    <input class="form-control" name="arzt_info" value="Fachärzte für Plastische und Ästhetische Chirurgie">

    <h3>Rechnung</h3>
    <input class="form-control" name="rechnungs_nr" value="RE-1396">
    <input class="form-control" type="date" name="rechnungs_datum" value="2025-06-16">
    <input class="form-control" type="date" name="liefer_datum" value="2025-06-16">
    <input class="form-control" name="kunden_nr" value="1266">

    <h3>Footer</h3>
    <input class="form-control" name="bank_name" value="Stadt-und Kreissparkasse">
    <input class="form-control" name="iban" value="DE89860555921090387926">
    <input class="form-control" name="bic" value="WELADE8LXXX">
    <input class="form-control" name="telefon" value="0341 68134570">
    <input class="form-control" name="fax" value="0341 68134571">
    <input class="form-control" name="email" value="kontakt@eseins.de">
    <input class="form-control" name="webseite" value="www.eseins.de">

    <button style="padding:10px 20px;">PDF erstellen</button>
</form>

</body>
</html>
