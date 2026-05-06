<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-semibold text-gray-800">Direktori Siswa</h2>
    <a href="/kesiswaan/create" class="btn-primary flex items-center gap-2 shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Siswa
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-500">
            <thead class="bg-gray-50 text-xs text-gray-700 uppercase border-b border-gray-200">
                <tr>
                    <th scope="col" class="px-6 py-4 font-semibold">NIS</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Nama Lengkap</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Tanggal Daftar</th>
                    <th scope="col" class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if(empty($siswa)): ?>
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada data siswa.</td>
                </tr>
                <?php else: ?>
                    <?php foreach($siswa as $row): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900"><?= esc($row['nis']) ?></td>
                        <td class="px-6 py-4"><?= esc($row['nama_lengkap']) ?></td>
                        <td class="px-6 py-4"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                        <td class="px-6 py-4 flex justify-end gap-3">
                            <a href="/kesiswaan/edit/<?= $row['id'] ?>" class="text-indigo-600 hover:text-indigo-900 font-medium transition-colors">Edit</a>
                            
                            <!-- Form Delete Terproteksi CSRF -->
                            <form action="/kesiswaan/delete/<?= $row['id'] ?>" method="POST" 
                                  x-data @submit.prevent="if(confirm('Hapus data siswa ini secara permanen?')) $el.submit()">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium transition-colors">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>