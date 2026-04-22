import { PDFDocument } from 'pdf-lib';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

async function mergeFinalReport() {
    try {
        console.log('--- Memulai Konsolidasi Laporan Master Akhir ---');
        
        const mergedPdf = await PDFDocument.create();
        
        // URUTAN KONSOLIDASI:
        // 1. Executive Summary (Overview Manajemen)
        // 2. Master Test Specification (Detail Teknis Pressman)
        // 3. User Acceptance Test (Bukti Operasional UAT)
        
        const filesToMerge = [
            'Executive_Summary.pdf',
            'Pressman_Formal_STR.pdf',
            'UAT.pdf'
        ];

        for (const fileName of filesToMerge) {
            const filePath = path.resolve(__dirname, fileName);
            
            if (!fs.existsSync(filePath)) {
                console.error(`ERROR: File ${fileName} tidak ditemukan. Pastikan generator sudah dijalankan.`);
                process.exit(1);
            }

            console.log(`Menggabungkan Bagian: ${fileName}...`);
            const pdfBytes = fs.readFileSync(filePath);
            const pdf = await PDFDocument.load(pdfBytes);
            
            const copiedPages = await mergedPdf.copyPages(pdf, pdf.getPageIndices());
            copiedPages.forEach((page) => mergedPdf.addPage(page));
        }

        const mergedPdfBytes = await mergedPdf.save();
        const outputPath = path.resolve(__dirname, 'Final_Master_QA_Nusa_Report.pdf');
        fs.writeFileSync(outputPath, mergedPdfBytes);

        console.log('\n=========================================');
        console.log(`SUKSES KONSOLIDASI MASTER!`);
        console.log(`File: Final_Master_QA_Nusa_Report.pdf`);
        console.log('=========================================');
        
    } catch (error) {
        console.error('Kesalahan fatal saat konsolidasi:', error);
        process.exit(1);
    }
}

mergeFinalReport();
