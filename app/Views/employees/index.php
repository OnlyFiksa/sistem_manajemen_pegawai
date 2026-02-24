<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<?php if(session()->getFlashdata('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 text-sm flex items-center gap-2">
        <span class="material-symbols-outlined">check_circle</span>
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900"><?= $title ?></h1>
        <p class="text-gray-500 text-sm mt-1">Kelola data seluruh pegawai aktif beserta jabatannya.</p>
    </div>
    
    <a href="/employees/create" class="bg-[#7ee236] hover:bg-[#5ba826] text-[#2c3925] font-bold py-2.5 px-4 rounded-lg flex items-center gap-2 shadow-md transition-colors">
        <span class="material-symbols-outlined text-[20px]">person_add</span> Tambah Pegawai
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm uppercase tracking-wider">
                <th class="p-4 font-semibold">Profil Pegawai</th>
                <th class="p-4 font-semibold">Posisi</th>
                <th class="p-4 font-semibold">Kontak</th>
                <th class="p-4 font-semibold w-32 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php foreach($employees as $emp): ?>
            <tr class="hover:bg-gray-50 transition-colors">
                
                <td class="p-4 flex items-center gap-4">
                    <img src="<?= base_url('uploads/employees/' . ($emp['photo'] ?: 'default.png')) ?>" 
                         alt="Foto Profil" class="w-12 h-12 rounded-full object-cover border border-gray-200 bg-gray-100">
                    <div>
                        <p class="font-bold text-gray-900"><?= esc($emp['name']) ?></p>
                        <p class="text-sm text-gray-500 font-mono"><?= esc($emp['nip']) ?></p>
                    </div>
                </td>

                <td class="p-4">
                    <p class="font-medium text-gray-800"><?= esc($emp['position_name']) ?></p>
                    <p class="text-sm text-[#5ba826] font-semibold"><?= esc($emp['department_name']) ?></p>
                </td>

                <td class="p-4">
                    <p class="text-sm text-gray-800"><?= esc($emp['email']) ?></p>
                    <p class="text-sm text-gray-500"><?= esc($emp['phone']) ?></p>
                </td>

                <td class="p-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="/employees/edit/<?= $emp['id'] ?>" class="w-8 h-8 rounded bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Edit">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </a>
                        <a href="/employees/delete/<?= $emp['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data pegawai ini?')" class="w-8 h-8 rounded bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </a>
                    </div>
                </td>

            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>