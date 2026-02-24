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
        <p class="text-gray-500 text-sm mt-1">Kelola data divisi atau departemen perusahaan.</p>
    </div>
    
    <a href="/departments/create" class="bg-[#7ee236] hover:bg-[#5ba826] text-[#2c3925] font-bold py-2.5 px-4 rounded-lg flex items-center gap-2 shadow-md transition-colors">
        <span class="material-symbols-outlined text-[20px]">add</span> Tambah Data
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm uppercase tracking-wider">
                <th class="p-4 font-semibold w-16 text-center">No</th>
                <th class="p-4 font-semibold">Nama Departemen</th>
                <th class="p-4 font-semibold w-40 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php $no = 1; foreach($departments as $dept): ?>
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="p-4 text-center text-gray-500"><?= $no++ ?></td>
                <td class="p-4 font-medium text-gray-900"><?= esc($dept['department_name']) ?></td>
                <td class="p-4 flex justify-center gap-2">
                    
                    <a href="/departments/edit/<?= $dept['id'] ?>" class="w-8 h-8 rounded bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Edit">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </a>
                    
                    <a href="/departments/delete/<?= $dept['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus departemen <?= esc($dept['department_name']) ?>?')" class="w-8 h-8 rounded bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </a>
                    
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>