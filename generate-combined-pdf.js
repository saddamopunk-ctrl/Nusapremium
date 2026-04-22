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

        const filePath = path.resolve(__dirname, 'Combined_QA_Report.html');
        console.log('Membaca file:', filePath);
        
        await page.goto(`file:///${filePath.replace(/\\/g, '/')}`, { 
            waitUntil: 'networkidle0',
            timeout: 90000
        });

        await page.pdf({
            path: path.resolve(__dirname, 'Full_Integrated_Testing_Report.pdf'),
            format: 'A4',
            printBackground: true,
            margin: { 
                top: '10mm', 
                bottom: '10mm', 
                left: '10mm', 
                right: '10mm' 
            }
        });

        await browser.close();
        console.log('PDF BERHASIL DIBUAT: Full_Integrated_Testing_Report.pdf');
    } catch (error) {
        console.error('Gagal membuat PDF:', error);
        process.exit(1);
    }
})();
