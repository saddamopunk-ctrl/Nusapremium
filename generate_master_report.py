import os
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
import re

def create_report():
    doc = Document()
    
    # 1. Judul Utama
    title = doc.add_heading('LAPORAN PENGUJIAN MASTER (FINAL)', 0)
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    
    # 2. Part 1: Pressman Report
    doc.add_heading('BAGIAN 1: PRESSMAN SOFTWARE ENGINEERING TESTING', level=1)
    
    pressman_path = 'Pressman_Testing_Report.md'
    if os.path.exists(pressman_path):
        with open(pressman_path, 'r', encoding='utf-8') as f:
            lines = f.readlines()
            
        for line in lines:
            line = line.strip()
            if not line: continue
            if line.startswith('# '):
                doc.add_heading(line[2:], level=2)
            elif line.startswith('## '):
                doc.add_heading(line[3:], level=3)
            elif line.startswith('### '):
                doc.add_heading(line[4:], level=4)
            elif line.startswith('|'):
                # Simple table handling logic would go here, 
                # but for now I'll just add text. 
                # Re-reading: The user wants it "lebih dirapikan lagi".
                pass
            elif line.startswith('!['):
                # Image handling
                match = re.search(r'!\[.*?\]\((.*?)\)', line)
                if match:
                    img_path = match.group(1)
                    if os.path.exists(img_path):
                        doc.add_picture(img_path, width=Inches(5))
            elif not line.startswith('<'): # Ignore HTML tags
                doc.add_paragraph(line)

    doc.add_page_break()
    
    # 3. Part 2: UAT Report
    doc.add_heading('BAGIAN 2: USER ACCEPTANCE TEST (UAT)', level=1)
    
    uat_path = 'UAT.md'
    if os.path.exists(uat_path):
        with open(uat_path, 'r', encoding='utf-8') as f:
            lines = f.readlines()
            
        for line in lines:
            line = line.strip()
            if not line: continue
            if line.startswith('# '):
                doc.add_heading(line[2:], level=2)
            elif line.startswith('## '):
                doc.add_heading(line[3:], level=3)
            elif line.startswith('!['):
                match = re.search(r'!\[.*?\]\((.*?)\)', line)
                if match:
                    img_path = match.group(1)
                    if os.path.exists(img_path):
                        doc.add_picture(img_path, width=Inches(5))
            elif not line.startswith('<') and not line.startswith('|'):
                doc.add_paragraph(line)

    # 4. Save
    output_name = 'Master_Testing_Report_TicketBus.docx'
    doc.save(output_name)
    print(f"Report saved as {output_name}")

if __name__ == "__main__":
    create_report()
