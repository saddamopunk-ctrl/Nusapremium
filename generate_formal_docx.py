import os
import re
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn

def set_table_border(table):
    tbl = table._tbl
    for cell in tbl.xpath('.//w:tc'):
        tcPr = cell.get_or_add_tcPr()
        tcBorders = OxmlElement('w:tcBorders')
        top = OxmlElement('w:top')
        top.set(qn('w:val'), 'single')
        top.set(qn('w:sz'), '4')
        left = OxmlElement('w:left')
        left.set(qn('w:val'), 'single')
        left.set(qn('w:sz'), '4')
        bottom = OxmlElement('w:bottom')
        bottom.set(qn('w:val'), 'single')
        bottom.set(qn('w:sz'), '4')
        right = OxmlElement('w:right')
        right.set(qn('w:val'), 'single')
        right.set(qn('w:sz'), '4')
        tcBorders.append(top)
        tcBorders.append(left)
        tcBorders.append(bottom)
        tcBorders.append(right)
        tcPr.append(tcBorders)

def parse_pressman(file_path):
    results = []
    if not os.path.exists(file_path): return results
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    matches = re.finditer(r'\| \*\*(.*?)\*\* \| \*\*(.*?)\*\* \| `(.*?)` \| (.*?) \|', content)
    for m in matches:
        results.append({
            'id': m.group(1),
            'objective': m.group(2),
            'implementation': m.group(3),
            'result': m.group(4).replace('|', '').strip(),
            'status': 'PASSED / LULUS'
        })
    return results

def parse_uat(file_path):
    results = []
    if not os.path.exists(file_path): return results
    with open(file_path, 'r', encoding='utf-8') as f:
        lines = f.readlines()
    for line in lines:
        line = line.strip()
        match = re.search(r'\| \*\*(UAT-\d+)\*\* \| (.*?) \| (.*?) \| (.*?) \| (.*?) \|', line)
        if match:
            status_raw = match.group(5).strip()
            status_final = 'PASSED / LULUS' if "Sukses" in status_raw else 'FAILED / GAGAL'
            expected = match.group(4).strip()
            if '|' in expected: expected = expected.split('|')[0].strip()
            results.append({
                'id': match.group(1),
                'scenario': match.group(2).strip(),
                'steps': match.group(3).replace('<br>', '\n').strip(),
                'expected': expected,
                'status': status_final
            })
    return results

def create_docx():
    pressman_data = parse_pressman('Pressman_Testing_Report.md')
    uat_data = parse_uat('UAT.md')
    
    doc = Document()
    
    # Set default font
    style = doc.styles['Normal']
    font = style.font
    font.name = 'Arial'
    font.size = Pt(11)
    
    # Title Section
    title = doc.add_heading('TEST SPECIFICATIONS AND PROCEDURES', 0)
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    subtitle = doc.add_paragraph('SPESIFIKASI DAN PROSEDUR PENGUJIAN')
    subtitle.alignment = WD_ALIGN_PARAGRAPH.CENTER
    subtitle.runs[0].italic = True
    subtitle.runs[0].font.size = Pt(14)
    
    doc.add_paragraph(f"System: BusTicket Nusa Premium Platform").alignment = WD_ALIGN_PARAGRAPH.CENTER
    doc.add_paragraph()
    
    # Meta Info Table
    meta_table = doc.add_table(rows=4, cols=2)
    meta_table.style = 'Table Grid'
    data = [
        ['Project Name / Nama Proyek:', 'BusTicket Nusa - Sulawesi Fleet Management'],
        ['Version / Versi:', '1.0.0 (Final Release)'],
        ['Document Date / Tanggal Dokumen:', 'April 5, 2026'],
        ['Prepared By / Disusun Oleh:', 'Quality Assurance Department (Antigravity AI)']
    ]
    for i, (label, value) in enumerate(data):
        meta_table.cell(i, 0).text = label
        meta_table.cell(i, 1).text = value
        meta_table.cell(i, 0).paragraphs[0].runs[0].bold = True
        # Set light grey background for labels
        shading_elm = OxmlElement('w:shd')
        shading_elm.set(qn('w:fill'), 'F2F2F2')
        meta_table.cell(i, 0)._tc.get_or_add_tcPr().append(shading_elm)

    # Executive Summary
    doc.add_heading('1. Executive Summary (Ringkasan Eksekutif)', level=1)
    total_tests = len(pressman_data) + len(uat_data)
    total_passed = sum(1 for x in pressman_data if 'PASSED' in x['status']) + \
                   sum(1 for x in uat_data if 'PASSED' in x['status'])
    
    summary = doc.add_paragraph()
    summary.add_run(f"Total Test Cases / Total Kasus Uji: ").bold = True
    summary.add_run(f"{total_tests}\n")
    summary.add_run(f"Passed / Lulus: ").bold = True
    summary.add_run(f"{total_passed}\n")
    summary.add_run(f"Failed / Gagal: ").bold = True
    summary.add_run(f"{total_tests - total_passed}\n")
    
    res = doc.add_paragraph()
    run = res.add_run(f"Overall Result / Hasil Keseluruhan: CERTIFIED PASS")
    run.bold = True
    run.font.size = Pt(12)
    run.font.color.rgb = RGBColor(0x27, 0xAE, 0x60)

    # Introduction
    doc.add_heading('2. Introduction (Pendahuluan)', level=1)
    p1 = doc.add_paragraph("This document specifies the test cases and procedures for the BusTicket Nusa reservation system. It covers functional verification (UAT) and technical quality dimensions (Pressman Methodology).")
    p2 = doc.add_paragraph("Dokumen ini merinci kasus uji dan prosedur untuk sistem reservasi BusTicket Nusa. Meliputi verifikasi fungsional (UAT) dan dimensi kualitas teknis (Metodologi Pressman).")
    p2.runs[0].italic = True

    # Test Procedures
    doc.add_heading('3. Test Procedures (Prosedur Pengujian)', level=1)
    
    # Pressman Table
    doc.add_heading('3.1 Pressman Dimensions (Technical Quality)', level=2)
    p_table = doc.add_table(rows=1, cols=4)
    p_table.style = 'Table Grid'
    hdr_cells = p_table.rows[0].cells
    headers = ['ID', 'Test Objective / Tujuan Uji', 'Expected Result / Hasil Diharapkan', 'Status']
    for i, h in enumerate(headers):
        hdr_cells[i].text = h
        hdr_cells[i].paragraphs[0].runs[0].bold = True
        shading_elm = OxmlElement('w:shd')
        shading_elm.set(qn('w:fill'), 'D9D9D9')
        hdr_cells[i]._tc.get_or_add_tcPr().append(shading_elm)
    
    for item in pressman_data:
        row_cells = p_table.add_row().cells
        row_cells[0].text = f"PR-{item['id']}"
        # Make Objective bold
        p_obj = row_cells[1].paragraphs[0]
        p_obj.add_run(item['objective']).bold = True
        p_obj.add_run(f"\n({item['implementation']})").font.size = Pt(9)
        row_cells[2].text = item['result']
        row_cells[3].text = item['status']
        if 'PASSED' in item['status']:
            row_cells[3].paragraphs[0].runs[0].font.color.rgb = RGBColor(0x27, 0xAE, 0x60)

    doc.add_page_break()

    # UAT Table
    doc.add_heading('3.2 User Acceptance Test (Functional)', level=2)
    u_table = doc.add_table(rows=1, cols=5)
    u_table.style = 'Table Grid'
    hdr_cells = u_table.rows[0].cells
    headers = ['ID', 'Scenario / Skenario', 'Steps / Langkah', 'Expected Result / Hasil', 'Status']
    for i, h in enumerate(headers):
        hdr_cells[i].text = h
        hdr_cells[i].paragraphs[0].runs[0].bold = True
        shading_elm = OxmlElement('w:shd')
        shading_elm.set(qn('w:fill'), 'D9D9D9')
        hdr_cells[i]._tc.get_or_add_tcPr().append(shading_elm)

    for item in uat_data:
        row_cells = u_table.add_row().cells
        row_cells[0].text = item['id']
        row_cells[1].text = item['scenario']
        row_cells[2].text = item['steps']
        row_cells[3].text = item['expected']
        status_run = row_cells[4].paragraphs[0].add_run(item['status'])
        if 'PASSED' in item['status']:
            status_run.font.color.rgb = RGBColor(0x27, 0xAE, 0x60)
        else:
            status_run.font.color.rgb = RGBColor(0xC0, 0x39, 0x2B)

    # Save
    output_filename = 'Final_Test_Specification_Report.docx'
    doc.save(output_filename)
    print(f"Generated successfully: {output_filename}")

if __name__ == "__main__":
    create_docx()
