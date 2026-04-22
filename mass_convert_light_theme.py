import os
import re

views_dir = 'f:/python/ticket_bus/resources/views'
exclude_files = ['welcome.blade.php'] # Already handled uniquely

def process_file(filepath):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()

    original_content = content
    
    # 1. Background colors
    content = content.replace('bg-[#020617]', 'bg-slate-50')
    content = content.replace('bg-[#01040f]', 'bg-white')
    content = content.replace('bg-slate-950', 'bg-white')
    
    # Glassmorphism/Dark overlays
    content = content.replace('bg-slate-900/50', 'bg-white/80')
    content = content.replace('bg-slate-900/60', 'bg-white/90')
    content = content.replace('bg-slate-900/40', 'bg-white')
    content = content.replace('bg-slate-900/80', 'bg-white')
    
    # Solid background elements
    content = content.replace('bg-slate-900', 'bg-white')
    content = content.replace('bg-slate-800', 'bg-slate-50')
    content = content.replace('bg-slate-700', 'bg-slate-100')
    
    # 2. Border colors
    content = content.replace('border-slate-800', 'border-slate-200')
    content = content.replace('border-slate-700', 'border-slate-300')
    content = content.replace('border-slate-600', 'border-slate-300')
    content = content.replace('border-white/10', 'border-slate-900/10')
    content = content.replace('border-white/20', 'border-slate-900/10')
    
    # 3. Text colors (Global)
    content = content.replace('text-white', 'text-slate-900')
    content = content.replace('text-slate-400', 'text-slate-600')
    content = content.replace('text-slate-300', 'text-slate-700')
    content = content.replace('text-slate-200', 'text-slate-800')
    
    # Text color correction for buttons/accents
    # If the button is blue, red, or green, the text should probably remain white, not slate-900.
    # E.g. bg-blue-600 ... text-slate-900 -> revert to text-white.
    
    # We will use regex to find elements having bg-blue/red/emerald and text-slate-900, to revert the text color.
    # Since Tailwind strings can be out of order (e.g. `text-slate-900 bg-blue-600` or `bg-blue-600 text-slate-900`),
    # we can use a simpler approach: any button/badge that is blue/emerald/red should ideally use white text.
    # Actually, light mode buttons often look okay with dark text, but let's fix strictly obvious ones.
    content = re.sub(r'(bg-[a-z]+-(?:500|600|700)[^"\'>]*?)text-slate-900', r'\1text-white', content)
    content = re.sub(r'text-slate-900([^"\'>]*?bg-[a-z]+-(?:500|600|700))', r'text-white\1', content)

    # 4. Global CSS hooks (within style tags)
    content = content.replace('background-color: #020617;', 'background-color: #f8fafc;')
    content = content.replace('background-color: #0f172a;', 'background-color: #f8fafc;')
    content = content.replace('color: #f8fafc;', 'color: #0f172a;')
    
    if original_content != content:
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(content)
        return True
    return False

modified_count = 0
for root, dirs, files in os.walk(views_dir):
    for file in files:
        if file.endswith('.blade.php') and file not in exclude_files:
            filepath = os.path.join(root, file)
            if process_file(filepath):
                modified_count += 1
                
print(f"Theme conversion completed. Modified {modified_count} files.")
