<?php

require __DIR__ . '/../../../vendor/autoload.php';

use Parsedown;
use Dompdf\Dompdf;
use Dompdf\Options;

$mdPath = __DIR__ . '/../../../Pressman_Testing_Report.md';
if (!file_exists($mdPath)) {
    echo "File Pressman_Testing_Report.md tidak ditemukan!\n";
    exit(1);
}

$mdContent = file_get_contents($mdPath);
$parsedown = new Parsedown();
$htmlBody = $parsedown->text($mdContent);

$htmlContent = "
<!DOCTYPE html>
<html>
<head>
    <meta charset=\"UTF-8\">
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; line-height: 1.5; color: #333; margin: 0; padding: 0; }
        .container { padding: 40px; }
        h1 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        h2 { color: #2c3e50; margin-top: 30px; border-left: 5px solid #2980b9; padding-left: 10px; }
        h3 { color: #2980b9; margin-top: 20px; }
        p { margin-bottom: 15px; }
        ul, ol { margin-bottom: 15px; padding-left: 20px; }
        li { margin-bottom: 5px; }
        code { background: #f4f4f4; border: 1px solid #ddd; padding: 2px 5px; border-radius: 3px; font-family: monospace; }
        pre { background: #f4f4f4; border: 1px solid #ddd; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        blockquote { border-left: 5px solid #bdc3c7; padding-left: 15px; color: #7f8c8d; font-style: italic; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        hr { border: 0; border-top: 1px solid #eee; margin: 25px 0; }
    </style>
</head>
<body>
    <div class=\"container\">
        {$htmlBody}
    </div>
</body>
</html>
";

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'sans-serif');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($htmlContent);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$outputPath = __DIR__ . '/../../../Pressman_Testing_Report.pdf';
if (file_put_contents($outputPath, $dompdf->output())) {
    echo "PDF berhasil dibuat: {$outputPath}\n";
} else {
    echo "Gagal menulis file PDF ke {$outputPath}\n";
    exit(1);
}
