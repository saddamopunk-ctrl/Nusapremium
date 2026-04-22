const fs = require('fs');
const path = require('path');

const adminDir = 'f:/python/ticket_bus/resources/views/admin';
const modules = ['buses', 'routes', 'schedules'];

function modernizeForm(filePath) {
    if (!fs.existsSync(filePath)) return;
    let content = fs.readFileSync(filePath, 'utf8');

    // Modernize container
    content = content.replace(/class="max-w-2xl mx-auto px-4 py-10"/g, 'class="max-w-4xl mx-auto px-4 py-12"');
    
    // Modernize Header
    content = content.replace(/class="text-2xl font-bold text-white mb-6"/g, 'class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight mb-8"');

    // Modernize Form Box
    content = content.replace(/class="bg-slate-900 border border-slate-800 rounded-2xl p-6/g, 'class="bg-slate-900/60 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-8 shadow-2xl');

    // Modernize Inputs
    content = content.replace(/bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-2.5/g, 'bg-slate-950/50 border border-slate-800 focus:border-blue-500/50 focus:ring-blue-500/20 text-white rounded-xl px-4 py-3 transition-all');

    // Modernize Buttons
    content = content.replace(/class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl text-sm transition-all"/g, 'class="flex-1 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg transition-all active:scale-95"');
    
    content = content.replace(/class="flex-1 py-2.5 text-center border border-slate-700 hover:border-slate-500 text-slate-300 rounded-xl text-sm transition-all"/g, 'class="flex-1 py-3 text-center border border-slate-800 bg-slate-900/40 hover:bg-slate-800 text-slate-400 hover:text-white rounded-xl font-bold transition-all"');

    fs.writeFileSync(filePath, content);
}

for (const mod of modules) {
    modernizeForm(path.join(adminDir, mod, 'create.blade.php'));
    modernizeForm(path.join(adminDir, mod, 'edit.blade.php'));
}

console.log("Create/Edit forms modernized!");
