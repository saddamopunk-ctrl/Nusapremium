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

        const filePath = path.resolve(__dirname, 'UAT.html');
        console.log('Membaca file:', filePath);
        
        await page.goto(`file:///${filePath.replace(/\\/g, '/')}`, { 
            waitUntil: 'networkidle0',
            timeout: 60000
        });

        await page.pdf({
            path: path.resolve(__dirname, 'UAT_Final_Report.pdf'),
            format: 'A4',
            printBackground: true,
            margin: { 
                top: '15mm', 
                bottom: '15mm', 
                left: '10mm', 
                right: '10mm' 
            }
        });

        await browser.close();
        console.log('PDF BERHASIL DIBUAT: UAT_Final_Report.pdf');
    } catch (error) {
        console.error('Gagal membuat PDF:', error);
        process.exit(1);
    }
})();
