import puppeteer from 'puppeteer';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

(async () => {
    try {
        const browser = await puppeteer.launch({ 
            headless: 'new',
            args: ['--no-sandbox', '--disable-setuid-sandbox']
        });
        const page = await browser.newPage();

        const filePath = path.resolve(__dirname, 'Pressman_Testing_Report.html');
        console.log('Membaca file:', filePath);
        
        await page.goto(`file:///${filePath.replace(/\\/g, '/')}`, { 
            waitUntil: 'networkidle0',
            timeout: 60000
        });

        await page.pdf({
            path: path.resolve(__dirname, 'Pressman_Testing_Report.pdf'),
            format: 'A4',
            printBackground: true,
            margin: { 
                top: '20mm', 
                bottom: '20mm', 
                left: '15mm', 
                right: '15mm' 
            },
            displayHeaderFooter: true,
            headerTemplate: '<div style="font-size: 10px; width: 100%; text-align: center; color: #999;">Pressman Testing Report - Ticket Bus Nusa</div>',
            footerTemplate: '<div style="font-size: 10px; width: 100%; text-align: center; color: #999;"><span class="pageNumber"></span> / <span class="totalPages"></span></div>',
        });

        await browser.close();
        console.log('PDF BERHASIL DIBUAT: Pressman_Testing_Report.pdf');
    } catch (error) {
        console.error('Gagal membuat PDF:', error);
        process.exit(1);
    }
})();
