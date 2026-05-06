<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = isset($siswa);
    $actionUrl = $isEdit ? "/kesiswaan/update/{$siswa['id']}" : "/kesiswaan/store";
?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="/kesiswaan" class="text-gray-500 hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-2xl font-semibold text-gray-800"><?= esc($title) ?></h2>
    </div>

    <!-- Alert Error Validasi -->
    <?php if(session()->has('errors')): ?>
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-md">
            <ul class="list-disc list-inside text-sm text-red-700">
                <?php foreach(session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form action="<?= $actionUrl ?>" method="POST" autocomplete="off">
            <?= csrf_field() ?>
            
            <div class="space-y-6">
                <!-- Field NIS -->
                <div>
                    <label for="nis" class="block text-sm font-medium text-gray-700">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" id="nis" 
                           value="<?= old('nis', $isEdit ? $siswa['nis'] : '') ?>" 
                           class="form-input" 
                           placeholder="Masukkan NIS unik" required>
                </div>

                <!-- Field Nama Lengkap -->
                <div>
                    <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" 
                           value="<?= old('nama_lengkap', $isEdit ? $siswa['nama_lengkap'] : '') ?>" 
                           class="form-input" 
                           placeholder="Nama sesuai dokumen resmi" required>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <a href="/kesiswaan" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors">Batal</a>
                <button type="submit" class="btn-primary">
                    <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Siswa' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>