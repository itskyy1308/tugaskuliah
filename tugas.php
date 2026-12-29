<?php
require_once 'config/koneksi.php';

// Ambil semua mata kuliah untuk dropdown filter
$list_matkul = mysqli_query($db, "SELECT * FROM mata_kuliah ORDER BY nama_matkul ASC");

// Tangkap parameter filter & pencarian
$cari   = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$matkul = isset($_GET['matkul']) ? (int)$_GET['matkul'] : 0;
$status = isset($_GET['status']) ? $_GET['status'] : '';

// Bangun query dinamis
$where = ["1=1"];
if ($cari !== '') {
    $cari_safe = mysqli_real_escape_string($db, $cari);
    $where[] = "(t.judul_tugas LIKE '%$cari_safe%' OR t.deskripsi LIKE '%$cari_safe%')";
}
if ($matkul > 0) {
    $where[] = "t.id_matkul = $matkul";
}
if ($status === 'Aktif' || $status === 'Selesai') {
    $status_safe = mysqli_real_escape_string($db, $status);
    $where[] = "t.status = '$status_safe'";
}

$sql = "
    SELECT t.*, m.nama_matkul, m.kode_matkul 
    FROM tugas t 
    JOIN mata_kuliah m ON t.id_matkul = m.id_matkul 
    WHERE " . implode(' AND ', $where) . "
    ORDER BY t.status ASC, (t.deadline < NOW()) ASC, t.deadline ASC
";
$query = mysqli_query($db, $sql);

include 'includes/header.php';
?>

<h4 class="fw-bold mb-3"><i class="bi bi-list-task me-2 text-primary"></i>Daftar Seluruh Tugas</h4>

<!-- Form Pencarian & Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="tugas.php" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="cari" class="form-control" placeholder="Cari judul atau deskripsi tugas..." value="<?= htmlspecialchars($cari); ?>">
            </div>
            <div class="col-md-3">
                <select name="matkul" class="form-select">
                    <option value="">-- Semua Mata Kuliah --</option>
                    <?php while ($m = mysqli_fetch_assoc($list_matkul)): ?>
                        <option value="<?= $m['id_matkul']; ?>" <?= ($matkul == $m['id_matkul']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($m['nama_matkul']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Status --</option>
                    <option value="Aktif" <?= ($status === 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                    <option value="Selesai" <?= ($status === 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
                <a href="tugas.php" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Daftar Tugas -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>Judul Tugas</th>
                    <th>Deadline</th>
                    <th>Pengingat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0): $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($query)): 
                        $dl = labelDeadline($row['deadline']);
                        $is_baru = isTugasBaru($row['created_at']);
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($row['nama_matkul']); ?></div>
                            <small class="text-muted"><?= htmlspecialchars($row['kode_matkul']); ?></small>
                        </td>
                        <td>
                            <span class="fw-semibold"><?= htmlspecialchars($row['judul_tugas']); ?></span>
                            <?php if ($is_baru): ?>
                                <span class="badge bg-info text-dark ms-1">Baru</span>
                            <?php endif; ?>
                        </td>
                        <td class="small"><?= date('d M Y, H:i', strtotime($row['deadline'])); ?> WIB</td>
                        <td>
                            <?php if ($row['status'] === 'Selesai'): ?>
                                <span class="badge bg-secondary">-</span>
                            <?php else: ?>
                                <span class="badge bg-<?= $dl['warna']; ?>"><?= $dl['teks']; ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $row['status'] === 'Aktif' ? 'primary' : 'success'; ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="detail.php?id=<?= $row['id_tugas']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada tugas yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>