import { PDFDocument } from 'pdf-lib';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

async function mergePdfs() {
    try {
        console.log('Memulai proses penggabungan PDF...');
        
        const mergedPdf = await PDFDocument.create();
        
        const filesToMerge = [
            'Full_Formal_QA_Report_TicketBus.pdf',
            'UAT_Final_Report.pdf',
            'Pressman_Testing_Report.pdf'
        ];

        for (const fileName of filesToMerge) {
            const filePath = path.resolve(__dirname, fileName);
            
            if (!fs.existsSync(filePath)) {
                console.warn(`Peringatan: File ${fileName} tidak ditemukan. Melewati...`);
                continue;
            }

            console.log(`Membaca: ${fileName}`);
            const pdfBytes = fs.readFileSync(filePath);
            const pdf = await PDFDocument.load(pdfBytes);
            const copiedPages = await mergedPdf.copyPages(pdf, pdf.getPageIndices());
            copiedPages.forEach((page) => mergedPdf.addPage(page));
        }

        const mergedPdfBytes = await mergedPdf.save();
        const outputPath = path.resolve(__dirname, 'Master_Total_QA_Report_TicketBus.pdf');
        fs.writeFileSync(outputPath, mergedPdfBytes);

        console.log(`\nSUKSES! Laporan gabungan telah dibuat: ${outputPath}`);
    } catch (error) {
        console.error('Terjadi kesalahan saat menggabungkan PDF:', error);
        process.exit(1);
    }
}

mergePdfs();
