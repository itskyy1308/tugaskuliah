<?php
require_once 'cek_login.php';
require_once '../config/koneksi.php';

$pesan = '';

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($db, "DELETE FROM mata_kuliah WHERE id_matkul = $id");
    $pesan = '<div class="alert alert-success">Mata kuliah berhasil dihapus.</div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_matkul = isset($_POST['id_matkul']) ? (int)$_POST['id_matkul'] : 0;
    $kode      = mysqli_real_escape_string($db, trim($_POST['kode_matkul']));
    $nama      = mysqli_real_escape_string($db, trim($_POST['nama_matkul']));
    $dosen     = mysqli_real_escape_string($db, trim($_POST['dosen_pengampu']));

    if ($id_matkul > 0) {
        mysqli_query($db, "UPDATE mata_kuliah SET kode_matkul='$kode', nama_matkul='$nama', dosen_pengampu='$dosen' WHERE id_matkul=$id_matkul");
        $pesan = '<div class="alert alert-success">Mata kuliah berhasil diperbarui.</div>';
    } else {
        mysqli_query($db, "INSERT INTO mata_kuliah (kode_matkul, nama_matkul, dosen_pengampu) VALUES ('$kode', '$nama', '$dosen')");
        $pesan = '<div class="alert alert-success">Mata kuliah berhasil ditambahkan.</div>';
    }
}

$query = mysqli_query($db, "SELECT * FROM mata_kuliah ORDER BY kode_matkul ASC");
include 'header_admin.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Mata Kuliah</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMatkul" onclick="resetMatkul()">
        <i class="bi bi-plus-circle me-1"></i>Tambah Mata Kuliah
    </button>
</div>

<?= $pesan; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>Dosen Pengampu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_matkul']); ?></span></td>
                    <td><?= htmlspecialchars($row['nama_matkul']); ?></td>
                    <td><?= htmlspecialchars($row['dosen_pengampu']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalMatkul"
                            onclick='editMatkul(<?= json_encode($row); ?>)'><i class="bi bi-pencil"></i> Edit</button>
                        <a href="matkul.php?hapus=<?= $row['id_matkul']; ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Hapus mata kuliah ini? Semua tugas terkait juga akan terhapus.');">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalMatkul" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="titleMatkul">Tambah Mata Kuliah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_matkul" id="id_matkul" value="0">
                    <div class="mb-3">
                        <label class="form-label">Kode Mata Kuliah</label>
                        <input type="text" name="kode_matkul" id="kode_matkul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Mata Kuliah</label>
                        <input type="text" name="nama_matkul" id="nama_matkul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dosen Pengampu</label>
                        <input type="text" name="dosen_pengampu" id="dosen_pengampu" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetMatkul() {
    document.getElementById('titleMatkul').innerText = 'Tambah Mata Kuliah';
    document.getElementById('id_matkul').value = '0';
    document.getElementById('kode_matkul').value = '';
    document.getElementById('nama_matkul').value = '';
    document.getElementById('dosen_pengampu').value = '';
}
function editMatkul(data) {
    document.getElementById('titleMatkul').innerText = 'Edit Mata Kuliah';
    document.getElementById('id_matkul').value = data.id_matkul;
    document.getElementById('kode_matkul').value = data.kode_matkul;
    document.getElementById('nama_matkul').value = data.nama_matkul;
    document.getElementById('dosen_pengampu').value = data.dosen_pengampu;
}
</script>

<?php include 'footer_admin.php'; ?>