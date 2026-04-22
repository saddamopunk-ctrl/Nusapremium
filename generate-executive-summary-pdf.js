import puppeteer from 'puppeteer';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

async function generateExecutiveSummary() {
    try {
        const browser = await puppeteer.launch({
            headless: 'new'
        });
        const page = await browser.newPage();
        
        const htmlPath = path.resolve(__dirname, 'Executive_Summary.html');
        const pdfPath = path.resolve(__dirname, 'Executive_Summary.pdf');
        
        await page.goto(`file://${htmlPath}`, { waitUntil: 'networkidle0' });
        
        await page.pdf({
            path: pdfPath,
            format: 'A4',
            printBackground: true,
            margin: { top: '0', right: '0', bottom: '0', left: '0' }
        });
        
        await browser.close();
        console.log(`EXECUTIVE SUMMARY PDF SUCCESS: Executive_Summary.pdf`);
    } catch (error) {
        console.error('Error generating Executive Summary PDF:', error);
        process.exit(1);
    }
}

generateExecutiveSummary();
