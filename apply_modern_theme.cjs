const fs = require('fs');
const path = require('path');

const viewsDir = 'f:/python/ticket_bus/resources/views/admin';
const dirs = ['buses', 'routes', 'schedules', 'bookings', 'feedbacks'];
const blobsHtml = `
<div class="relative min-h-[85vh] overflow-hidden">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-40 -left-20 w-72 h-72 bg-indigo-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 pt-32 pb-12">`;

for (const module of dirs) {
    const indexPath = path.join(viewsDir, module, 'index.blade.php');
    if (fs.existsSync(indexPath)) {
        let content = fs.readFileSync(indexPath, 'utf8');
        
        // Wrap container if not already min-h-[85vh]
        if (!content.includes('min-h-[85vh]')) {
            content = content.replace('<div class="max-w-7xl mx-auto px-4 pt-32 pb-12">', blobsHtml);
            
            // Adding closing divs before @endsection
            content = content.replace(/@endsection/g, '    </div>\n</div>\n\n<style>\n    @keyframes blob {\n        0% { transform: translate(0px, 0px) scale(1); }\n        33% { transform: translate(30px, -50px) scale(1.1); }\n        66% { transform: translate(-20px, 20px) scale(0.9); }\n        100% { transform: translate(0px, 0px) scale(1); }\n    }\n    .animate-blob { animation: blob 7s infinite; }\n    .animation-delay-2000 { animation-delay: 2s; }\n</style>\n@endsection');
        }

        // Modernize table wrappers
        content = content.replace(/bg-slate-900 border border-slate-800 rounded-2xl/g, 'bg-slate-900/60 backdrop-blur-xl border border-slate-700/50 rounded-3xl shadow-2xl');
        content = content.replace(/bg-slate-800\/50/g, 'bg-slate-800/40'); // Table hover consistency
        
        // Make back links floaty
        content = content.replace(/class="text-blue-400 hover:text-blue-300 transition-all flex items-center gap-2 mb-4 group font-medium w-fit"/g, 'class="px-4 py-1.5 bg-slate-800/80 hover:bg-slate-700 text-slate-300 hover:text-white rounded-full text-xs font-bold border border-slate-700 transition-all flex items-center gap-2 mb-6 group w-fit shadow-lg backdrop-blur-sm"');
        
        // Better button glow
        content = content.replace(/bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-xl/g, 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-[0_0_20px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)]');

        // Heading fix
        content = content.replace(/class="text-2xl font-bold text-white"/g, 'class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight"');

        fs.writeFileSync(indexPath, content);
    }
}

console.log("Modern theme applied to index pages!");
