<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenHR Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden font-sans">
    
    <aside class="w-64 bg-[#2c3925] text-white flex flex-col shadow-xl z-20">
        <div class="p-6 text-2xl font-bold flex items-center gap-3 border-b border-white/10">
            <span class="material-symbols-outlined text-[#7ee236]">eco</span> 
            <span class="tracking-tight">GreenHR</span>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Menu Utama</p>
            
            <?php if(session()->get('role') == 'admin'): ?>
                <a href="/departments" class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10 transition-colors <?= (url_is('departments*')) ? 'bg-[#7ee236] text-[#2c3925] font-bold' : '' ?>">
                    <span class="material-symbols-outlined">domain</span> Departemen
                </a>
                <a href="/positions" class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10 transition-colors <?= (url_is('positions*')) ? 'bg-[#7ee236] text-[#2c3925] font-bold' : '' ?>">
                    <span class="material-symbols-outlined">work</span> Jabatan
                </a>
                <a href="/employees" class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10 transition-colors <?= (url_is('employees*')) ? 'bg-[#7ee236] text-[#2c3925] font-bold' : '' ?>">
                    <span class="material-symbols-outlined">groups</span> Pegawai
                </a>
            
            <?php else: ?>
                <a href="/profile" class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10 transition-colors <?= (url_is('profile*')) ? 'bg-[#7ee236] text-[#2c3925] font-bold' : '' ?>">
                    <span class="material-symbols-outlined">person</span> Profil Saya
                </a>
            <?php endif; ?>
        </nav>

        <div class="p-4 border-t border-white/10 bg-black/20">
            <div class="flex items-center gap-3 mb-4 px-2">
                <div class="w-10 h-10 rounded-full bg-[#7ee236] text-[#2c3925] flex items-center justify-center font-bold text-lg">
                    <?= substr(session()->get('name'), 0, 1) ?>
                </div>
                <div>
                    <p class="text-sm font-bold truncate w-32"><?= session()->get('name') ?></p>
                    <p class="text-xs text-gray-400 capitalize"><?= session()->get('role') ?></p>
                </div>
            </div>
            <a href="/logout" class="flex items-center justify-center gap-2 p-2.5 bg-red-500/10 text-red-400 rounded-lg hover:bg-red-500 hover:text-white transition-colors text-sm font-bold">
                <span class="material-symbols-outlined text-[20px]">logout</span> Keluar
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="bg-white shadow-sm border-b border-gray-200 px-8 py-4 flex justify-between items-center z-10">
            <h2 class="text-xl font-bold text-gray-800">Dashboard Panel</h2>
            <div class="text-sm text-gray-500"><?= date('l, d F Y') ?></div>
        </header>
        
        <div class="flex-1 overflow-y-auto p-8 bg-gray-50">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

</body>
</html>