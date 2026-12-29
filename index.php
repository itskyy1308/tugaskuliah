<?php
require_once 'config/koneksi.php';

// Hitung statistik tugas
$q_total   = mysqli_query($db, "SELECT COUNT(*) AS jml FROM tugas");
$total     = mysqli_fetch_assoc($q_total)['jml'];

$q_aktif   = mysqli_query($db, "SELECT COUNT(*) AS jml FROM tugas WHERE status = 'Aktif' AND deadline >= NOW()");
$aktif     = mysqli_fetch_assoc($q_aktif)['jml'];

$q_urgent  = mysqli_query($db, "SELECT COUNT(*) AS jml FROM tugas WHERE status = 'Aktif' AND deadline >= NOW() AND deadline <= DATE_ADD(NOW(), INTERVAL 3 DAY)");
$urgent    = mysqli_fetch_assoc($q_urgent)['jml'];

$q_baru    = mysqli_query($db, "SELECT COUNT(*) AS jml FROM tugas WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)");
$baru      = mysqli_fetch_assoc($q_baru)['jml'];

// Ambil 6 tugas aktif dengan deadline terdekat
$query_tugas = mysqli_query($db, "
    SELECT t.*, m.nama_matkul, m.kode_matkul 
    FROM tugas t 
    JOIN mata_kuliah m ON t.id_matkul = m.id_matkul 
    WHERE t.status = 'Aktif' 
    ORDER BY (t.deadline < NOW()) ASC, t.deadline ASC 
    LIMIT 6
");

include 'includes/header.php';
?>

<!-- Notifikasi Otomatis -->
<?php if ($urgent > 0 || $baru > 0): ?>
<div class="alert alert-warning border-0 shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <i class="bi bi-bell-fill me-2"></i>
        <?php if ($urgent > 0): ?>
            <strong>Perhatian!</strong> Ada <strong><?= $urgent; ?> tugas</strong> yang deadline-nya kurang dari 3 hari lagi.
        <?php endif; ?>
        <?php if ($baru > 0): ?>
            <span class="ms-2 badge bg-primary"><?= $baru; ?> Tugas Baru</span>
        <?php endif; ?>
    </div>
    <a href="tugas.php" class="btn btn-sm btn-warning fw-semibold">Cek Sekarang</a>
</div>
<?php endif; ?>

<!-- Statistik Ringkas -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Tugas</div>
                <div class="fs-3 fw-bold text-primary"><?= $total; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Tugas Aktif</div>
                <div class="fs-3 fw-bold text-success"><?= $aktif; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Mendekati Deadline</div>
                <div class="fs-3 fw-bold text-danger"><?= $urgent; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Baru (24 Jam)</div>
                <div class="fs-3 fw-bold text-info"><?= $baru; ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Tugas Terdekat -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Deadline Terdekat</h5>
    <a href="tugas.php" class="text-decoration-none small fw-semibold">Lihat Semua <i class="bi bi-arrow-right"></i></a>
</div>

<div class="row g-3">
    <?php if (mysqli_num_rows($query_tugas) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($query_tugas)): 
            $dl = labelDeadline($row['deadline']);
            $is_baru = isTugasBaru($row['created_at']);
            $class_card = $dl['lewat'] ? 'card-lewat' : ($dl['urgent'] ? 'card-urgent' : '');
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 card-tugas <?= $class_card; ?>">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2 gap-1">
                        <span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($row['nama_matkul']); ?></span>
                        <?php if ($is_baru): ?>
                            <span class="badge bg-info text-dark">Baru</span>
                        <?php endif; ?>
                    </div>
                    <h6 class="card-title fw-bold mb-2"><?= htmlspecialchars($row['judul_tugas']); ?></h6>
                    <p class="card-text text-muted small flex-grow-1">
                        <?= htmlspecialchars(mb_strimwidth($row['deskripsi'], 0, 90, '...')); ?>
                    </p>
                    <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="badge bg-<?= $dl['warna']; ?>">
                            <i class="bi bi-calendar-event me-1"></i><?= $dl['teks']; ?>
                        </span>
                        <a href="detail.php?id=<?= $row['id_tugas']; ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-light border text-center py-4 text-muted">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                Belum ada tugas aktif saat ini.
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
