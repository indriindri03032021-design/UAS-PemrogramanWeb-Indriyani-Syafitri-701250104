<?php
// Halaman Utama SIPENMA
declare(strict_types=1);
session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Mahasiswa.php';
require_once __DIR__ . '/classes/MataKuliah.php';
require_once __DIR__ . '/classes/Nilai.php';
require_once __DIR__ . '/includes/functions.php';

try {
    $db = (new Database())->connect();
} catch (PDOException $error) {
    die('Koneksi database gagal. Pastikan MySQL aktif dan database sipenma sudah diimpor. Detail: ' . e($error->getMessage()));
}

$mahasiswaModel = new Mahasiswa($db);
$mataKuliahModel = new MataKuliah($db);
$nilaiModel = new Nilai($db);

$page = $_GET['page'] ?? 'dashboard';
$allowedPages = ['dashboard', 'mahasiswa', 'matakuliah', 'nilai'];
if (!in_array($page, $allowedPages, true)) $page = 'dashboard';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($page === 'mahasiswa' && $action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [trim($_POST['nim'] ?? ''), trim($_POST['nama'] ?? ''), trim($_POST['jurusan'] ?? ''), trim($_POST['angkatan'] ?? '')];
            if (in_array('', $data, true)) throw new InvalidArgumentException('Semua kolom mahasiswa wajib diisi.');
            if ($id > 0) $mahasiswaModel->update($id, ...$data);
            else $mahasiswaModel->create(...$data);
            flash('success', 'Data mahasiswa berhasil disimpan.');
        } elseif ($page === 'mahasiswa' && $action === 'delete') {
            $mahasiswaModel->delete((int)$_POST['id']);
            flash('success', 'Data mahasiswa berhasil dihapus.');
        } elseif ($page === 'matakuliah' && $action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $kode = trim($_POST['kode_mk'] ?? '');
            $nama = trim($_POST['nama_mk'] ?? '');
            $sks = (int)($_POST['sks'] ?? 0);
            if ($kode === '' || $nama === '' || $sks < 1 || $sks > 6) throw new InvalidArgumentException('Isi semua data. SKS harus 1 sampai 6.');
            if ($id > 0) $mataKuliahModel->update($id, $kode, $nama, $sks);
            else $mataKuliahModel->create($kode, $nama, $sks);
            flash('success', 'Mata kuliah berhasil disimpan.');
        } elseif ($page === 'matakuliah' && $action === 'delete') {
            $mataKuliahModel->delete((int)$_POST['id']);
            flash('success', 'Mata kuliah berhasil dihapus.');
        } elseif ($page === 'nilai' && $action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $mahasiswaId = (int)($_POST['mahasiswa_id'] ?? 0);
            $mkId = (int)($_POST['mata_kuliah_id'] ?? 0);
            $tugas = (float)($_POST['nilai_tugas'] ?? -1);
            $uts = (float)($_POST['nilai_uts'] ?? -1);
            $uas = (float)($_POST['nilai_uas'] ?? -1);
            if ($mahasiswaId < 1 || $mkId < 1) throw new InvalidArgumentException('Pilih mahasiswa dan mata kuliah.');
            if ($id > 0) $nilaiModel->update($id, $mahasiswaId, $mkId, $tugas, $uts, $uas);
            else $nilaiModel->create($mahasiswaId, $mkId, $tugas, $uts, $uas);
            flash('success', 'Nilai berhasil dihitung dan disimpan.');
        } elseif ($page === 'nilai' && $action === 'delete') {
            $nilaiModel->delete((int)$_POST['id']);
            flash('success', 'Data nilai berhasil dihapus.');
        }
    } catch (Throwable $error) {
        flash('danger', $error->getMessage());
    }
    redirect($page);
}

$pageTitle = '';
switch ($page) {
    case 'mahasiswa':
        $pageTitle = 'Data Mahasiswa';
        break;
    case 'matakuliah':
        $pageTitle = 'Mata Kuliah';
        break;
    case 'nilai':
        $pageTitle = 'Data Nilai';
        break;
    default:
        $pageTitle = 'Dashboard';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
    <div class="topbar">
        <div>
            <div class="muted small">Sistem Pengelolaan Nilai Mahasiswa</div>
            <h1 class="page-heading"><?= e($pageTitle) ?></h1>
        </div>
        <div class="text-end"><span class="badge text-bg-light p-2">UAS • NIM 701250104</span></div>
    </div>
    <?php showFlash(); ?>

    <?php if ($page === 'dashboard'): ?>
        <?php
        $recent = array_slice($nilaiModel->getAll(), 0, 5);
        $totalMhs = $mahasiswaModel->count();
        $totalMk = $mataKuliahModel->count();
        $totalNilai = $nilaiModel->count();
        ?>
        <div class="row g-3 mb-4">
            <?php foreach ([['Total Mahasiswa', $totalMhs, '♙'], ['Mata Kuliah', $totalMk, '▤'], ['Data Nilai', $totalNilai, '▣'], ['Rata-rata Nilai', number_format($nilaiModel->rataRata(), 2), '★']] as $stat): ?>
                <div class="col-6 col-xl-3"><div class="stat-card"><div class="d-flex justify-content-between"><span class="stat-label"><?= e((string)$stat[0]) ?></span><span class="stat-icon"><?= e((string)$stat[2]) ?></span></div><div class="stat-value"><?= e((string)$stat[1]) ?></div></div></div>
            <?php endforeach; ?>
        </div>
        <section class="panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div><h5 class="fw-bold mb-1">Nilai Terbaru</h5><div class="muted small">Ringkasan nilai mahasiswa yang terakhir dimasukkan</div></div>
                <a href="index.php?page=nilai" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            <div class="table-responsive"><table class="table align-middle">
                <thead><tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th><th>Predikat</th></tr></thead>
                <tbody>
                <?php if (!$recent): ?><tr><td colspan="7" class="text-center muted py-4">Belum ada data nilai.</td></tr><?php endif; ?>
                <?php foreach ($recent as $row): ?>
                    <tr><td><strong><?= e($row['nama']) ?></strong><div class="small muted"><?= e($row['nim']) ?></div></td><td><?= e($row['nama_mk']) ?></td><td><?= e($row['nilai_tugas']) ?></td><td><?= e($row['nilai_uts']) ?></td><td><?= e($row['nilai_uas']) ?></td><td><span class="score-pill"><?= e($row['nilai_akhir']) ?></span></td><td><span class="badge text-bg-success"><?= e($row['predikat']) ?></span></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        </section>

    <?php elseif ($page === 'mahasiswa'): ?>
        <?php
        $edit = isset($_GET['edit']) ? $mahasiswaModel->find((int)$_GET['edit']) : null;
        $rows = $mahasiswaModel->getAll(trim($_GET['q'] ?? ''));
        ?>
        <div class="row g-3">
            <div class="col-lg-4"><section class="panel">
                <h5 class="fw-bold mb-3"><?= $edit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' ?></h5>
                <form method="post">
                    <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? 0)) ?>">
                    <div class="mb-3"><label class="form-label">NIM</label><input class="form-control" name="nim" required value="<?= e($edit['nim'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Nama Lengkap</label><input class="form-control" name="nama" required value="<?= e($edit['nama'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Program Studi</label><input class="form-control" name="jurusan" required value="<?= e($edit['jurusan'] ?? 'Sistem Informasi') ?>"></div>
                    <div class="mb-3"><label class="form-label">Angkatan</label><input class="form-control" name="angkatan" required maxlength="4" value="<?= e($edit['angkatan'] ?? '2025') ?>"></div>
                    <button class="btn btn-primary w-100">Simpan Mahasiswa</button>
                    <?php if ($edit): ?><a class="btn btn-light w-100 mt-2" href="index.php?page=mahasiswa">Batal edit</a><?php endif; ?>
                </form>
            </section></div>
            <div class="col-lg-8"><section class="panel">
                <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">Daftar Mahasiswa</h5><form class="d-flex gap-2"><input type="hidden" name="page" value="mahasiswa"><input class="form-control form-control-sm" name="q" placeholder="Cari NIM/nama" value="<?= e($_GET['q'] ?? '') ?>"><button class="btn btn-sm btn-outline-secondary">Cari</button></form></div>
                <div class="table-responsive"><table class="table"><thead><tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th><th>Aksi</th></tr></thead><tbody>
                <?php foreach ($rows as $row): ?><tr><td><?= e($row['nim']) ?></td><td><?= e($row['nama']) ?></td><td><?= e($row['jurusan']) ?></td><td><?= e($row['angkatan']) ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="index.php?page=mahasiswa&edit=<?= (int)$row['id'] ?>">Edit</a> <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button data-confirm class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr><?php endforeach; ?>
                <?php if (!$rows): ?><tr><td colspan="5" class="text-center muted">Data tidak ditemukan.</td></tr><?php endif; ?>
                </tbody></table></div>
            </section></div>
        </div>

    <?php elseif ($page === 'matakuliah'): ?>
        <?php $edit = isset($_GET['edit']) ? $mataKuliahModel->find((int)$_GET['edit']) : null; $rows = $mataKuliahModel->getAll(); ?>
        <div class="row g-3">
            <div class="col-lg-4"><section class="panel"><h5 class="fw-bold mb-3"><?= $edit ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' ?></h5>
                <form method="post"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? 0)) ?>">
                    <div class="mb-3"><label class="form-label">Kode Mata Kuliah</label><input class="form-control" name="kode_mk" required value="<?= e($edit['kode_mk'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Nama Mata Kuliah</label><input class="form-control" name="nama_mk" required value="<?= e($edit['nama_mk'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Jumlah SKS</label><input class="form-control" type="number" name="sks" min="1" max="6" required value="<?= e((string)($edit['sks'] ?? 3)) ?>"></div>
                    <button class="btn btn-primary w-100">Simpan Mata Kuliah</button>
                    <?php if ($edit): ?><a class="btn btn-light w-100 mt-2" href="index.php?page=matakuliah">Batal edit</a><?php endif; ?>
                </form></section></div>
            <div class="col-lg-8"><section class="panel"><h5 class="fw-bold mb-3">Daftar Mata Kuliah</h5><div class="table-responsive"><table class="table"><thead><tr><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Aksi</th></tr></thead><tbody>
                <?php foreach ($rows as $row): ?><tr><td><?= e($row['kode_mk']) ?></td><td><?= e($row['nama_mk']) ?></td><td><?= e((string)$row['sks']) ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="index.php?page=matakuliah&edit=<?= (int)$row['id'] ?>">Edit</a> <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button data-confirm class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr><?php endforeach; ?>
                <?php if (!$rows): ?><tr><td colspan="4" class="text-center muted">Belum ada mata kuliah.</td></tr><?php endif; ?>
            </tbody></table></div></section></div>
        </div>

    <?php elseif ($page === 'nilai'): ?>
        <?php
        $edit = isset($_GET['edit']) ? $nilaiModel->find((int)$_GET['edit']) : null;
        $rows = $nilaiModel->getAll();
        $mahasiswaRows = $mahasiswaModel->getAll();
        $mkRows = $mataKuliahModel->getAll();
        ?>
        <div class="row g-3">
            <div class="col-lg-4"><section class="panel"><h5 class="fw-bold mb-3"><?= $edit ? 'Edit Nilai' : 'Input Nilai' ?></h5>
                <?php if (!$mahasiswaRows || !$mkRows): ?><div class="alert alert-warning">Tambahkan mahasiswa dan mata kuliah terlebih dahulu.</div><?php else: ?>
                <form method="post"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? 0)) ?>">
                    <div class="mb-3"><label class="form-label">Mahasiswa</label><select class="form-select" name="mahasiswa_id" required><option value="">Pilih mahasiswa</option><?php foreach ($mahasiswaRows as $m): ?><option value="<?= (int)$m['id'] ?>" <?= (int)($edit['mahasiswa_id'] ?? 0)===(int)$m['id']?'selected':'' ?>><?= e($m['nim'].' - '.$m['nama']) ?></option><?php endforeach; ?></select></div>
                    <div class="mb-3"><label class="form-label">Mata Kuliah</label><select class="form-select" name="mata_kuliah_id" required><option value="">Pilih mata kuliah</option><?php foreach ($mkRows as $mk): ?><option value="<?= (int)$mk['id'] ?>" <?= (int)($edit['mata_kuliah_id'] ?? 0)===(int)$mk['id']?'selected':'' ?>><?= e($mk['kode_mk'].' - '.$mk['nama_mk']) ?></option><?php endforeach; ?></select></div>
                    <?php foreach (['nilai_tugas'=>'Nilai Tugas','nilai_uts'=>'Nilai UTS','nilai_uas'=>'Nilai UAS'] as $field=>$label): ?><div class="mb-3"><label class="form-label"><?= e($label) ?></label><input class="form-control" type="number" name="<?= e($field) ?>" min="0" max="100" step="0.01" required value="<?= e((string)($edit[$field] ?? '0')) ?>"></div><?php endforeach; ?>
                    <div class="small muted mb-3">Bobot: Tugas 30%, UTS 30%, UAS 40%. Nilai akhir dan predikat dihitung otomatis.</div>
                    <button class="btn btn-primary w-100">Hitung & Simpan</button>
                    <?php if ($edit): ?><a class="btn btn-light w-100 mt-2" href="index.php?page=nilai">Batal edit</a><?php endif; ?>
                </form><?php endif; ?>
            </section></div>
            <div class="col-lg-8"><section class="panel"><h5 class="fw-bold mb-3">Rekap Nilai Mahasiswa</h5><div class="table-responsive"><table class="table"><thead><tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Akhir</th><th>Predikat</th><th>Aksi</th></tr></thead><tbody>
                <?php foreach ($rows as $row): ?><tr><td><strong><?= e($row['nama']) ?></strong><div class="small muted"><?= e($row['nim']) ?></div></td><td><?= e($row['nama_mk']) ?></td><td><?= e($row['nilai_tugas']) ?></td><td><?= e($row['nilai_uts']) ?></td><td><?= e($row['nilai_uas']) ?></td><td><span class="score-pill"><?= e($row['nilai_akhir']) ?></span></td><td><span class="badge text-bg-success"><?= e($row['predikat']) ?></span></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="index.php?page=nilai&edit=<?= (int)$row['id'] ?>">Edit</a> <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button data-confirm class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr><?php endforeach; ?>
                <?php if (!$rows): ?><tr><td colspan="8" class="text-center muted">Belum ada data nilai.</td></tr><?php endif; ?>
            </tbody></table></div></section></div>
        </div>
    <?php endif; ?>
    <div class="text-center muted small mt-4">Grade Management System • UAS Pemrograman Web 2 • 2026</div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
