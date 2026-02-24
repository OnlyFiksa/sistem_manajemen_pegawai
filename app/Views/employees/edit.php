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

    <form action="/employees/update/<?= $employee['id'] ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-[#5ba826] border-b pb-2">Informasi Akun</h3>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="<?= old('name', $employee['name']) ?>" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email Akses</label>
                    <input type="email" name="email" value="<?= old('email', $employee['email']) ?>" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">NIP (Tidak dapat diubah)</label>
                    <input type="text" name="nip" value="<?= $employee['nip'] ?>" readonly 
                           class="w-full px-4 py-2 border border-gray-200 bg-gray-100 rounded-lg text-gray-500 cursor-not-allowed font-mono font-bold">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                    <select name="gender" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                        <?php $gender = old('gender', $employee['gender']); ?>
                        <option value="L" <?= $gender == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= $gender == 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="text-lg font-bold text-[#5ba826] border-b pb-2">Data Kepegawaian</h3>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Departemen</label>
                    <select name="department_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                        <?php $deptId = old('department_id', $employee['department_id']); ?>
                        <?php foreach($departments as $dept): ?>
                            <option value="<?= $dept['id'] ?>" <?= $deptId == $dept['id'] ? 'selected' : '' ?>><?= esc($dept['department_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jabatan</label>
                    <select name="position_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                        <?php $posId = old('position_id', $employee['position_id']); ?>
                        <?php foreach($positions as $pos): ?>
                            <option value="<?= $pos['id'] ?>" <?= $posId == $pos['id'] ? 'selected' : '' ?>><?= esc($pos['position_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Gaji Pokok (Rp)</label>
                    <input type="number" name="salary" value="<?= old('salary', intval($employee['salary'])) ?>" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Ganti Foto (Opsional)</label>
                    <div class="flex items-center gap-4">
                        <img src="<?= base_url('uploads/employees/' . ($employee['photo'] ?: 'default.png')) ?>" alt="Preview" class="w-12 h-12 rounded-lg object-cover border border-gray-200">
                        <input type="file" name="photo" accept="image/*" 
                               class="w-full px-4 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none text-sm file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti foto profil.</p>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap</label>
            <textarea name="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none"><?= old('address', $employee['address']) ?></textarea>
        </div>
        
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">No. HP / WhatsApp</label>
            <input type="text" name="phone" value="<?= old('phone', $employee['phone']) ?>" required 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
        </div>

        <div class="flex gap-4 border-t pt-6">
            <a href="/employees" class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors">Batal</a>
            <button type="submit" class="px-6 py-3 bg-blue-500 text-white font-bold rounded-lg hover:bg-blue-600 transition-colors shadow-md">Update Pegawai</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>