<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
    <div class="flex items-center gap-4 mb-6">
        <a href="/profile" class="p-2 hover:bg-gray-100 rounded-full transition-colors">
            <span class="material-symbols-outlined text-gray-600">arrow_back</span>
        </a>
        <h1 class="text-2xl font-bold text-gray-900"><?= $title ?></h1>
    </div>
    
    <?php if (session('validation')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm flex items-start gap-3">
            <span class="material-symbols-outlined text-[20px] mt-0.5">error</span>
            <div>
                <p class="font-bold mb-1">Periksa kembali data Anda:</p>
                <ul class="list-disc list-inside text-xs">
                    <?php foreach (session('validation')->getErrors() as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <form action="/profile/update" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div class="space-y-6 text-center md:text-left">
                <div class="relative inline-block">
                    <img src="<?= base_url('uploads/employees/' . ($employee['photo'] ?: 'default.png')) ?>" alt="Foto Profil" class="w-40 h-40 rounded-2xl object-cover border-4 border-white shadow-lg mx-auto md:mx-0">
                    <label for="photo" class="absolute -bottom-2 -right-2 bg-white p-2 rounded-full shadow-md border border-gray-200 cursor-pointer hover:bg-gray-50">
                        <span class="material-symbols-outlined text-gray-600">photo_camera</span>
                        <input type="file" name="photo" id="photo" class="hidden" accept="image/*">
                    </label>
                </div>
                <p class="text-xs text-gray-500 italic">Klik ikon kamera untuk ganti foto profil.</p>

                <div class="pt-4 border-t border-gray-100">
                    <label class="block text-gray-500 text-xs font-bold uppercase mb-1">Nomor Induk Pegawai (NIP)</label>
                    <p class="font-mono font-bold text-gray-400 text-lg bg-gray-50 p-2 rounded"><?= $employee['nip'] ?></p>
                    <p class="text-[10px] text-red-400 mt-1">* NIP tidak dapat diubah secara mandiri.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="<?= old('name', $employee['name']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email Akses</label>
                    <input type="email" value="<?= $employee['email'] ?>" disabled class="w-full px-4 py-2 border border-gray-200 bg-gray-50 text-gray-400 rounded-lg cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">No. HP / WhatsApp</label>
                    <input type="text" name="phone" value="<?= old('phone', $employee['phone']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap</label>
                    <textarea name="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7ee236] focus:outline-none"><?= old('address', $employee['address']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="flex gap-4 border-t pt-6">
            <a href="/profile" class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors">Batal</a>
            <button type="submit" class="px-6 py-3 bg-[#7ee236] text-[#2c3925] font-bold rounded-lg hover:bg-[#5ba826] transition-colors shadow-md">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>