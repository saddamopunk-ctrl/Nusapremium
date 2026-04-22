import HTMLtoDOCX from '@turbodocx/html-to-docx';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Fungsi untuk mengubah file image menjadi base64 agar tersemat di DOCX
function getBase64Image(filePath) {
    if (!fs.existsSync(filePath)) return '';
    const fileContent = fs.readFileSync(filePath);
    const extension = path.extname(filePath).replace('.', '');
    return `data:image/${extension};base64,${fileContent.toString('base64')}`;
}

async function generateMasterDocx() {
    try {
        console.log('--- Memulai Pembuatan Master Report DOCX ---');

        // 1. Baca sumber-sumber HTML
        const summaryHtml = fs.readFileSync(path.resolve(__dirname, 'Executive_Summary.html'), 'utf-8');
        const pressmanHtml = fs.readFileSync(path.resolve(__dirname, 'Pressman_Formal_STR_Report.html'), 'utf-8');
        const uatHtml = fs.readFileSync(path.resolve(__dirname, 'UAT.html'), 'utf-8');

        // 2. Gabungkan HTML menjadi satu string besar (ambil konten body saja agar CSS tidak konflik)
        // Kita gunakan pendekatan template sederhana
        let fullHtml = `
            <div class="executive-summary">${summaryHtml}</div>
            <div style="page-break-after: always;"></div>
            <div class="pressman-report">${pressmanHtml}</div>
            <div style="page-break-after: always;"></div>
            <div class="uat-report">${uatHtml}</div>
        `;

        // 3. Proses Gambar: Ganti path relatif dengan Base64
        const imageRegex = /src=["']uat_evidence_live\/([^"']+)["']/g;
        fullHtml = fullHtml.replace(imageRegex, (match, fileName) => {
            const imgPath = path.resolve(__dirname, 'uat_evidence_live', fileName);
            console.log(`Menyematkan Gambar: ${fileName}...`);
            const base64 = getBase64Image(imgPath);
            return `src="${base64}"`;
        });

        // 4. Konversi ke DOCX
        const docxBuffer = await HTMLtoDOCX(fullHtml, null, {
            table: { row: { cantSplit: true } },
            footer: true,
            pageNumber: true,
        });

        const outputPath = path.resolve(__dirname, 'Final_Master_QA_Nusa_Report.docx');
        fs.writeFileSync(outputPath, docxBuffer);

        console.log('\n=========================================');
        console.log(`SUKSES! Laporan Master DOCX telah dibuat:`);
        console.log(`File: ${outputPath}`);
        console.log('=========================================');

    } catch (error) {
        console.error('Terjadi kesalahan saat pembuatan DOCX:', error);
        process.exit(1);
    }
}

generateMasterDocx();
