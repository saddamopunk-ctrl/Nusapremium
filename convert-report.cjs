const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');
const { marked } = require('marked');

(async () => {
    try {
        const mdPath = path.resolve(__dirname, 'Pressman_Testing_Report.md');
        const mdContent = fs.readFileSync(mdPath, 'utf8');
        
        // Convert Markdown to HTML with basic styles
        const htmlBody = marked.parse(mdContent);
        const htmlContent = `
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; margin: 40px; color: #333; }
                h1, h2, h3 { color: #2c3e50; }
                pre { background: #f4f4f4; padding: 10px; border-radius: 5px; overflow-x: auto; }
                code { background: #f4f4f4; padding: 2px 4px; border-radius: 3px; }
                blockquote { border-left: 5px solid #ccc; padding-left: 15px; color: #666; font-style: italic; }
                table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
                @page { margin: 20mm; }
            </style>
        </head>
        <body>
            ${htmlBody}
        </body>
        </html>
        `;

        const htmlPath = path.resolve(__dirname, 'Pressman_Report_Temp.html');
        fs.writeFileSync(htmlPath, htmlContent);

        const browser = await puppeteer.launch({ headless: 'new' });
        const page = await browser.newPage();
        await page.goto(`file:///${htmlPath.replace(/\\/g, '/')}`, { waitUntil: 'networkidle0' });

        await page.pdf({
            path: path.resolve(__dirname, 'Pressman_Testing_Report.pdf'),
            format: 'A4',
            printBackground: true,
            margin: { top: '15mm', bottom: '15mm', left: '10mm', right: '10mm' }
        });

        await browser.close();
        fs.unlinkSync(htmlPath); // Clean up
        console.log('PDF berhasil dibuat: Pressman_Testing_Report.pdf');
    } catch (error) {
        console.error('Gagal membuat PDF:', error);
    }
})();
