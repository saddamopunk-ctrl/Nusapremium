import os
import re
from datetime import datetime

def parse_pressman(file_path):
    results = []
    if not os.path.exists(file_path):
        return results
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract rows from markdown table
    # | **2.1** | **Content Testing** | `test_1_content_testing...` | Berhasil memverifikasi data... |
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
    if not os.path.exists(file_path):
        return results
    with open(file_path, 'r', encoding='utf-8') as f:
        lines = f.readlines()
    
    for line in lines:
        line = line.strip()
        # Improved regex to handle trailing pipes and extra text
        match = re.search(r'\| \*\*(UAT-\d+)\*\* \| (.*?) \| (.*?) \| (.*?) \| (.*?) \|', line)
        if match:
            status_raw = match.group(5).strip()
            # If status_raw contains "Sukses", it's a pass
            status_final = 'PASSED / LULUS' if "Sukses" in status_raw else 'FAILED / GAGAL'
            
            # Clean up expected result if it contains parts of the next column
            expected = match.group(4).strip()
            if '|' in expected:
                expected = expected.split('|')[0].strip()

            results.append({
                'id': match.group(1),
                'scenario': match.group(2).strip(),
                'steps': match.group(3).replace('<br>', '\n').strip(),
                'expected': expected,
                'status': status_final
            })
    return results

def generate_html():
    pressman_data = parse_pressman('Pressman_Testing_Report.md')
    uat_data = parse_uat('UAT.md')
    
    with open('test_specifications_procedures_final.html', 'r', encoding='utf-8') as f:
        html = f.read()
        
    # Generate Pressman rows
    press_rows = ""
    for item in pressman_data:
        press_rows += f"""
        <tr>
            <td>PR-{item['id']}</td>
            <td><strong>{item['objective']}</strong><br><small>{item['implementation']}</small></td>
            <td>{item['result']}</td>
            <td class="pass">{item['status']}</td>
        </tr>
        """
    
    # Generate UAT rows
    uat_rows_html = ""
    for item in uat_data:
        uat_rows_html += f"""
        <tr>
            <td>{item['id']}</td>
            <td><strong>{item['scenario']}</strong></td>
            <td>{item['steps'].replace('\n', '<br>')}</td>
            <td>{item['expected']}</td>
            <td class="pass">{item['status']}</td>
        </tr>
        """
    
    html = html.replace('<!-- Data from Pressman_Testing_Report.md will be inserted here -->', press_rows)
    html = html.replace('<!-- Data from UAT.md will be inserted here -->', uat_rows_html)
    
    # Generate summary stats
    total_tests = len(pressman_data) + len(uat_data)
    total_passed = sum(1 for x in pressman_data if 'PASSED' in x['status']) + \
                   sum(1 for x in uat_data if 'PASSED' in x['status'])
    
    summary_html = f"""
    <p>Total Test Cases / Total Kasus Uji: <strong>{total_tests}</strong></p>
    <p>Passed / Lulus: <strong style="color: green;">{total_passed}</strong></p>
    <p>Failed / Gagal: <strong style="color: red;">{total_tests - total_passed}</strong></p>
    """
    html = html.replace('<!-- Results summary will be inserted here -->', summary_html)
    
    output_filename = 'Final_Test_Specification_Report.html'
    with open(output_filename, 'w', encoding='utf-8') as f:
        f.write(html)
    print(f"Generated successfully: {output_filename}")

if __name__ == "__main__":
    generate_html()
