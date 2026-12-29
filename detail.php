<?php
require_once 'config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = mysqli_query($db, "
    SELECT t.*, m.nama_matkul, m.kode_matkul, m.dosen_pengampu, a.nama_lengkap AS pembuat
    FROM tugas t
    JOIN mata_kuliah m ON t.id_matkul = m.id_matkul
    LEFT JOIN admin a ON t.id_admin = a.id_admin
    WHERE t.id_tugas = $id
");

$tugas = mysqli_fetch_assoc($query);

if (!$tugas) {
    header("Location: tugas.php");
    exit;
}

$dl = labelDeadline($tugas['deadline']);
include 'includes/header.php';
?>

<div class="mb-3">
    <a href="tugas.php" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Tugas</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="badge bg-primary-subtle text-primary me-1"><?= htmlspecialchars($tugas['kode_matkul']); ?></span>
            <span class="fw-semibold text-secondary"><?= htmlspecialchars($tugas['nama_matkul']); ?></span>
        </div>
        <div>
            <span class="badge bg-<?= $tugas['status'] === 'Aktif' ? 'primary' : 'success'; ?> me-1">
                Status: <?= $tugas['status']; ?>
            </span>
            <?php if ($tugas['status'] === 'Aktif'): ?>
                <span class="badge bg-<?= $dl['warna']; ?>"><?= $dl['teks']; ?></span>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body p-4">
        <h3 class="fw-bold mb-3"><?= htmlspecialchars($tugas['judul_tugas']); ?></h3>
        
        <div class="row g-3 mb-4 text-muted small">
            <div class="col-md-4">
                <i class="bi bi-person-badge me-1 text-primary"></i>
                <strong>Dosen:</strong> <?= htmlspecialchars($tugas['dosen_pengampu']); ?>
            </div>
            <div class="col-md-4">
                <i class="bi bi-calendar-event me-1 text-danger"></i>
                <strong>Deadline:</strong> <?= date('d F Y, H:i', strtotime($tugas['deadline'])); ?> WIB
            </div>
            <div class="col-md-4">
                <i class="bi bi-clock me-1 text-secondary"></i>
                <strong>Diposting:</strong> <?= date('d M Y', strtotime($tugas['created_at'])); ?>
                <?= $tugas['pembuat'] ? 'oleh ' . htmlspecialchars($tugas['pembuat']) : ''; ?>
            </div>
        </div>

        <hr>

        <h6 class="fw-bold mb-2">Deskripsi / Instruksi Tugas:</h6>
        <div class="bg-light p-3 rounded border mb-4" style="white-space: pre-line;">
            <?= htmlspecialchars($tugas['deskripsi']); ?>
        </div>

        <?php if (!empty($tugas['link_pengumpulan'])): ?>
            <a href="<?= htmlspecialchars($tugas['link_pengumpulan']); ?>" target="_blank" class="btn btn-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i>Buka Link Pengumpulan
            </a>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>