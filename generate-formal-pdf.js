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

        const filePath = path.resolve(__dirname, 'Full_QA_Report_Formal.html');
        console.log('Membaca file report formal:', filePath);
        
        await page.goto(`file:///${filePath.replace(/\\/g, '/')}`, { 
            waitUntil: 'networkidle0',
            timeout: 90000
        });

        await page.pdf({
            path: path.resolve(__dirname, 'Full_Formal_QA_Report_TicketBus.pdf'),
            format: 'A4',
            printBackground: true,
            margin: { 
                top: '0mm', 
                bottom: '0mm', 
                left: '0mm', 
                right: '0mm' 
            },
            displayHeaderFooter: false
        });

        await browser.close();
        console.log('PDF FORMAL BERHASIL DIBUAT: Full_Formal_QA_Report_TicketBus.pdf');
    } catch (error) {
        console.error('Gagal membuat PDF Formal:', error);
        process.exit(1);
    }
})();
