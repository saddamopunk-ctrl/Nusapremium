import puppeteer from 'puppeteer';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

(async () => {
    try {
        console.log('🚀 Memulai pembuatan PDF Spesifikasi Pengujian dan Prosedur...');
        
        const browser = await puppeteer.launch({ 
            headless: 'new',
            args: ['--no-sandbox', '--disable-setuid-sandbox']
        });
        const page = await browser.newPage();

        const filePath = path.resolve(__dirname, 'Test_Specification_Procedures.html');
        console.log('📄 Membaca file:', filePath);
        
        await page.goto(`file:///${filePath.replace(/\\/g, '/')}`, { 
            waitUntil: 'networkidle0',
            timeout: 60000
        });

        // Wait for fonts to load
        await page.evaluateHandle('document.fonts.ready');
        await new Promise(resolve => setTimeout(resolve, 2000));

        const outputPath = path.resolve(__dirname, 'Test_Specification_Procedures.pdf');
        
        await page.pdf({
            path: outputPath,
            format: 'A4',
            printBackground: true,
            margin: { 
                top: '10mm', 
                bottom: '10mm', 
                left: '10mm', 
                right: '10mm' 
            },
            displayHeaderFooter: true,
            headerTemplate: '<div></div>',
            footerTemplate: `
                <div style="width:100%; text-align:center; font-size:8px; color:#64748b; font-family:Inter,sans-serif; padding:0 20px;">
                    <span>Spesifikasi Pengujian dan Prosedur — BusTicket Nusa Premium v1.0</span>
                    <span style="float:right;">Halaman <span class="pageNumber"></span> / <span class="totalPages"></span></span>
                </div>
            `
        });

        await browser.close();
        console.log('✅ PDF BERHASIL DIBUAT:', outputPath);
    } catch (error) {
        console.error('❌ Gagal membuat PDF:', error);
        process.exit(1);
    }
})();
