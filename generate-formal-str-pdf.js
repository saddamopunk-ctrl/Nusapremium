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

        const filePath = path.resolve(__dirname, 'Pressman_Formal_STR_Report.html');
        console.log('Generating Formal STR PDF target:', filePath);
        
        await page.goto(`file:///${filePath.replace(/\\/g, '/')}`, { 
            waitUntil: 'networkidle0',
            timeout: 60000
        });

        await page.pdf({
            path: path.resolve(__dirname, 'Pressman_Formal_STR.pdf'),
            format: 'A4',
            printBackground: true,
            margin: { 
                top: '0mm', 
                bottom: '0mm', 
                left: '0mm', 
                right: '0mm' 
            },
            displayHeaderFooter: false, // The HTML has its own headers/footers
        });

        await browser.close();
        console.log('FORMAL PDF SUCCESS: Pressman_Formal_STR.pdf');
    } catch (error) {
        console.error('Failed to generate Formal PDF:', error);
        process.exit(1);
    }
})();
