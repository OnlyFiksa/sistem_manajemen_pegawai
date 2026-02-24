<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
    <h1 class="text-2xl font-bold text-gray-900 mb-6"><?= $title ?></h1>
    
    <?php if (session('validation')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm flex items-start gap-3">
            <span class="material-symbols-outlined text-[20px] mt-0.5">error</span>
            <div>
                <p class="font-bold mb-1">Mohon perbaiki kesalahan berikut:</p>
                <ul class="list-disc list-inside">
                    <?php foreach (session('validation')->getErrors() as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <form action="/employees/store" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-[#5ba826] border-b pb-2">Informasi Akun</h3>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="<?= old('name') ?>" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email Akses</label>
                    <input type="email" name="email" value="<?= old('email') ?>" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">NIP (Ter-generate Otomatis)</label>
                    <input type="text" name="nip_display" value="<?= $nextNip ?>" readonly 
                           class="w-full px-4 py-2 border border-gray-200 bg-gray-100 rounded-lg text-gray-500 cursor-not-allowed font-mono font-bold">
                    <p class="text-[10px] text-gray-400 mt-1 italic">* Format: EMP-TAHUN-URUTAN</p>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                    <select name="gender" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                        <option value="L" <?= old('gender') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= old('gender') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="text-lg font-bold text-[#5ba826] border-b pb-2">Data Kepegawaian</h3>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Departemen</label>
                    <select name="department_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                        <option value="">Pilih Departemen...</option>
                        <?php foreach($departments as $dept): ?>
                            <option value="<?= $dept['id'] ?>" <?= old('department_id') == $dept['id'] ? 'selected' : '' ?>><?= esc($dept['department_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jabatan</label>
                    <select name="position_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                        <option value="">Pilih Jabatan...</option>
                        <?php foreach($positions as $pos): ?>
                            <option value="<?= $pos['id'] ?>" <?= old('position_id') == $pos['id'] ? 'selected' : '' ?>><?= esc($pos['position_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Gaji Pokok (Rp)</label>
                    <input type="number" name="salary" value="<?= old('salary') ?>" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Upload Foto</label>
                    <input type="file" name="photo" accept="image/*" required 
                           class="w-full px-4 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none text-sm file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#7ee236] file:text-[#2c3925] hover:file:bg-[#5ba826]">
                </div>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap</label>
            <textarea name="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none"><?= old('address') ?></textarea>
        </div>
        
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">No. HP / WhatsApp</label>
            <input type="text" name="phone" value="<?= old('phone') ?>" required 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
        </div>

        <div class="flex gap-4 border-t pt-6">
            <a href="/employees" class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors">Batal</a>
            <button type="submit" class="px-6 py-3 bg-[#7ee236] text-[#2c3925] font-bold rounded-lg hover:bg-[#5ba826] transition-colors shadow-md">Simpan Pegawai</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>