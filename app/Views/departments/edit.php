<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
    <h1 class="text-2xl font-bold text-gray-900 mb-6"><?= $title ?></h1>
    
    <form action="/departments/update/<?= $department['id'] ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Nama Departemen</label>
            <input type="text" name="department_name" value="<?= esc($department['department_name']) ?>" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7ee236]">
        </div>
        
        <div class="flex gap-4">
            <a href="/departments" class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors">Batal</a>
            <button type="submit" class="px-6 py-3 bg-blue-500 text-white font-bold rounded-lg hover:bg-blue-600 transition-colors shadow-md">Update Data</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>