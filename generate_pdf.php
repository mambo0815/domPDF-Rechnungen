<?php

require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Upload-Verzeichnis
$uploadDir = __DIR__ . "/uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$logoPath = "";

// Wenn ein Logo hochgeladen wurde:
if (!empty($_FILES['logo_file']['name'])) {

    $fileTmp  = $_FILES['logo_file']['tmp_name'];
    $fileName = "logo_" . time() . "_" . basename($_FILES['logo_file']['name']);
    $targetPath = $uploadDir . $fileName;

    // Datei speichern
    move_uploaded_file($fileTmp, $targetPath);

    // Für domPDF muss der absolute Pfad oder vollständige URL angegeben werden
    $logoPath = $targetPath;
}

// domPDF Optionen
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// POST-Daten + Logo-Pfad an Template übergeben
$_POST['logo_path'] = $logoPath;

// HTML laden
ob_start();
include "template_pdf.php";
$html = ob_get_clean();

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Download
$dompdf->stream("Rechnung.pdf", ["Attachment" => true]); 
exit;
