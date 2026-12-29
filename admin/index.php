<?php
require_once 'cek_login.php';
require_once '../config/koneksi.php';

$jml_tugas  = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS jml FROM tugas"))['jml'];
$jml_aktif  = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS jml FROM tugas WHERE status = 'Aktif'"))['jml'];
$jml_matkul = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS jml FROM mata_kuliah"))['jml'];
$jml_admin  = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS jml FROM admin"))['jml'];

include 'header_admin.php';
?>

<h4 class="fw-bold mb-3">Dashboard Admin</h4>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <div class="small opacity-75">Total Tugas</div>
                <div class="fs-2 fw-bold"><?= $jml_tugas; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <div class="small opacity-75">Tugas Aktif</div>
                <div class="fs-2 fw-bold"><?= $jml_aktif; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <div class="small opacity-75">Mata Kuliah</div>
                <div class="fs-2 fw-bold"><?= $jml_matkul; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm bg-dark text-white">
            <div class="card-body">
                <div class="small opacity-75">Akun Admin</div>
                <div class="fs-2 fw-bold"><?= $jml_admin; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="fw-bold mb-3">Akses Cepat</h6>
        <div class="d-flex flex-wrap gap-2">
            <a href="tugas.php" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Kelola & Tambah Tugas</a>
            <a href="matkul.php" class="btn btn-outline-primary"><i class="bi bi-book me-1"></i>Kelola Mata Kuliah</a>
            <a href="akun.php" class="btn btn-outline-dark"><i class="bi bi-people me-1"></i>Kelola Akun Admin</a>
        </div>
    </div>
</div>

<?php include 'footer_admin.php'; ?>