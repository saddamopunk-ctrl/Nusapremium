<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Barryvdh\DomPDF\Facade\Pdf;
use Parsedown;
use Illuminate\Support\Facades\File;

class GeneratePressmanPdf extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pressman:pdf';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate Professional Technical PDF (Safe Mode) from Pressman_Testing_Report.md';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $mdPath = base_path('Pressman_Testing_Report.md');
        
        if (!File::exists($mdPath)) {
            $this->error("File tidak ditemukan: {$mdPath}");
            return 1;
        }

        $this->info("Membaca file Markdown...");
        $mdContent = File::get($mdPath);

        $this->info("Mengonversi Markdown ke HTML...");
        $parsedown = new Parsedown();
        $htmlContent = $parsedown->text($mdContent);

        // SAFE MODE: Remove images from PDF if GD is missing to prevent crash
        $this->info("Menghilangkan tag gambar (Safe Mode - Untuk stabilitas PDF)...");
        $htmlContent = preg_replace('/<img[^>]+>/i', '<p style="color:#7f8c8d; font-style:italic; border:1px dashed #ccc; padding:10px; font-size:10pt;">[Bukti Visual Tersedia di Laporan Versi HTML]</p>', $htmlContent);

        // Tambahkan styling profesional untuk PDF Formal
        $fullHtml = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                @page { margin: 2.5cm; }
                body { font-family: 'Helvetica', 'Arial', sans-serif; line-height: 1.5; color: #333; text-align: justify; }
                
                .page-break { page-break-after: always; }
                
                .cover { text-align: center; padding-top: 5cm; border: 10px double #2c3e50; height: 20cm; margin-top: -1cm; }
                .cover h1 { font-size: 36pt; margin-bottom: 0px; color: #2c3e50; border: none; }
                .cover h2 { font-size: 18pt; color: #7f8c8d; border: none; margin-top: 10px; margin-bottom: 4cm; }
                .cover p { font-size: 14pt; margin: 5px 0; }
                .cover .footer-cover { margin-top: 5cm; font-weight: bold; border-top: 2px solid #eee; padding-top: 1cm; }

                h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 12px; margin-top: 40px; text-transform: uppercase; }
                h2 { color: #2c3e50; margin-top: 30px; border-left: 6px solid #3498db; padding-left: 15px; background: #f8f9fa; padding: 10px 15px; }
                h3 { color: #2980b9; margin-top: 25px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
                
                table { border-collapse: collapse; width: 100%; margin: 25px 0; border: 2px solid #34495e; }
                th, td { border: 1px solid #ddd; padding: 10px; }
                th { background-color: #34495e; color: white; text-transform: uppercase; font-size: 9pt; }
                tr:nth-child(even) { background-color: #f9f9f9; }
                
                pre { background: #1e1e1e; padding: 15px; border-radius: 6px; color: #d4d4d4; font-size: 8pt; margin: 15px 0; }
                code { font-family: 'Courier New', Courier, monospace; }

                .status-pass { color: #27ae60; font-weight: bold; text-transform: uppercase; }
                .footer { position: fixed; bottom: -1.5cm; left: 0; right: 0; height: 1cm; text-align: center; font-size: 9pt; color: #95a5a6; border-top: 1px solid #eee; padding-top: 10px; }
            </style>
        </head>
        <body>
            <div class='footer'>Ticket Bus Project - Quality Assurance Formal Report (Pressman Standard)</div>
            <div class='container'>
                {$htmlContent}
            </div>
        </body>
        </html>
        ";

        $this->info("Menghasilkan PDF Teknis...");
        $pdf = Pdf::loadHTML($fullHtml);
        $this->info("Ukuran kertas A4...");
        $pdf->setPaper('A4', 'portrait');
        
        $outputPath = base_path('Pressman_Testing_Report.pdf');
        $pdf->save($outputPath);

        $this->info("PDF FORMAL BERHASIL: {$outputPath}");
        
        return 0;
    }
}
