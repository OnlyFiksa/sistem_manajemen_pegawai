<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900"><?= $title ?></h1>
        <p class="text-gray-500 text-sm mt-1">Informasi detail data diri dan kepegawaian Anda.</p>
    </div>
    
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded-lg text-sm shadow-sm">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
</div>

<div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="h-32 bg-gradient-to-r from-[#5ba826] to-[#7ee236]"></div>
    
    <div class="px-8 pb-8 relative">
        <div class="relative -mt-16 mb-4 flex justify-between items-end">
            <img src="<?= base_url('uploads/employees/' . ($employee['photo'] ?: 'default.png')) ?>" alt="Foto Profil" class="w-32 h-32 rounded-xl object-cover border-4 border-white shadow-md bg-white">
            
            <a href="/profile/edit" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-lg flex items-center gap-2 transition-colors text-sm border border-gray-200">
                <span class="material-symbols-outlined text-[18px]">edit</span> Edit Profil
            </a>
        </div>

        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900"><?= esc($employee['name']) ?></h2>
            <p class="text-[#5ba826] font-semibold text-lg"><?= esc($employee['position_name']) ?> di <?= esc($employee['department_name']) ?></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-4 border-r border-gray-100 pr-4">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider border-b pb-2">Data Perusahaan</h3>
                
                <div>
                    <p class="text-[11px] text-gray-500 uppercase font-bold">NIP</p>
                    <p class="font-mono font-bold text-gray-900 text-lg"><?= esc($employee['nip']) ?></p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500 uppercase font-bold">Gaji Pokok</p>
                    <p class="font-medium text-gray-900 text-lg">Rp <?= number_format($employee['salary'], 0, ',', '.') ?></p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500 uppercase font-bold">Tanggal Bergabung</p>
                    <p class="font-medium text-gray-900"><?= date('d F Y', strtotime($employee['created_at'])) ?></p>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider border-b pb-2">Kontak & Pribadi</h3>
                
                <div>
                    <p class="text-[11px] text-gray-500 uppercase font-bold">Email Akses</p>
                    <p class="font-medium text-gray-900"><?= esc($employee['email']) ?></p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500 uppercase font-bold">WhatsApp</p>
                    <p class="font-medium text-gray-900"><?= esc($employee['phone']) ?></p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500 uppercase font-bold">Jenis Kelamin</p>
                    <p class="font-medium text-gray-900"><?= $employee['gender'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></p>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500 uppercase font-bold">Alamat</p>
                    <p class="font-medium text-gray-900 text-sm italic"><?= esc($employee['address']) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>