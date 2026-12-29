<?php
require_once 'cek_login.php';
require_once '../config/koneksi.php';

$pesan = '';

// Hapus tugas
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($db, "DELETE FROM tugas WHERE id_tugas = $id");
    $pesan = '<div class="alert alert-success">Tugas berhasil dihapus.</div>';
}

// Tambah atau Edit tugas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tugas  = isset($_POST['id_tugas']) ? (int)$_POST['id_tugas'] : 0;
    $id_matkul = (int)$_POST['id_matkul'];
    $id_admin  = (int)$_SESSION['admin_id'];
    $judul     = mysqli_real_escape_string($db, trim($_POST['judul_tugas']));
    $deskripsi = mysqli_real_escape_string($db, trim($_POST['deskripsi']));
    $deadline  = mysqli_real_escape_string($db, $_POST['deadline']);
    $link      = mysqli_real_escape_string($db, trim($_POST['link_pengumpulan']));
    $status    = mysqli_real_escape_string($db, $_POST['status']);

    if ($id_tugas > 0) {
        $sql = "UPDATE tugas SET id_matkul=$id_matkul, judul_tugas='$judul', deskripsi='$deskripsi', deadline='$deadline', link_pengumpulan='$link', status='$status' WHERE id_tugas=$id_tugas";
        mysqli_query($db, $sql);
        $pesan = '<div class="alert alert-success">Tugas berhasil diperbarui.</div>';
    } else {
        $sql = "INSERT INTO tugas (id_matkul, id_admin, judul_tugas, deskripsi, deadline, link_pengumpulan, status) VALUES ($id_matkul, $id_admin, '$judul', '$deskripsi', '$deadline', '$link', '$status')";
        mysqli_query($db, $sql);
        $pesan = '<div class="alert alert-success">Tugas baru berhasil ditambahkan.</div>';
    }
}

$list_matkul = mysqli_query($db, "SELECT * FROM mata_kuliah ORDER BY nama_matkul ASC");
$data_matkul = [];
while ($m = mysqli_fetch_assoc($list_matkul)) {
    $data_matkul[] = $m;
}

$query = mysqli_query($db, "
    SELECT t.*, m.nama_matkul 
    FROM tugas t 
    JOIN mata_kuliah m ON t.id_matkul = m.id_matkul 
    ORDER BY t.deadline DESC
");

include 'header_admin.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Tugas</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTugas" onclick="resetForm()">
        <i class="bi bi-plus-circle me-1"></i>Tambah Tugas
    </button>
</div>

<?= $pesan; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>Judul Tugas</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_matkul']); ?></td>
                    <td><?= htmlspecialchars($row['judul_tugas']); ?></td>
                    <td class="small"><?= date('d M Y, H:i', strtotime($row['deadline'])); ?> WIB</td>
                    <td>
                        <span class="badge bg-<?= $row['status'] === 'Aktif' ? 'primary' : 'success'; ?>">
                            <?= $row['status']; ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalTugas"
                            onclick='editTugas(<?= json_encode($row); ?>)'>
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <a href="tugas.php?hapus=<?= $row['id_tugas']; ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin ingin menghapus tugas ini?');">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Tugas -->
<div class="modal fade" id="modalTugas" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">Tambah Tugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_tugas" id="id_tugas" value="0">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Mata Kuliah</label>
                            <select name="id_matkul" id="id_matkul" class="form-select" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                <?php foreach ($data_matkul as $m): ?>
                                    <option value="<?= $m['id_matkul']; ?>"><?= htmlspecialchars($m['nama_matkul']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Judul Tugas</label>
                            <input type="text" name="judul_tugas" id="judul_tugas" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi / Instruksi</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Deadline</label>
                            <input type="datetime-local" name="deadline" id="deadline" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link Pengumpulan (Opsional)</label>
                            <input type="url" name="link_pengumpulan" id="link_pengumpulan" class="form-control" placeholder="https://...">
                        </div>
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
function resetForm() {
    document.getElementById('modalTitle').innerText = 'Tambah Tugas';
    document.getElementById('id_tugas').value = '0';
    document.getElementById('id_matkul').value = '';
    document.getElementById('judul_tugas').value = '';
    document.getElementById('deskripsi').value = '';
    document.getElementById('deadline').value = '';
    document.getElementById('link_pengumpulan').value = '';
    document.getElementById('status').value = 'Aktif';
}

function editTugas(data) {
    document.getElementById('modalTitle').innerText = 'Edit Tugas';
    document.getElementById('id_tugas').value = data.id_tugas;
    document.getElementById('id_matkul').value = data.id_matkul;
    document.getElementById('judul_tugas').value = data.judul_tugas;
    document.getElementById('deskripsi').value = data.deskripsi;
    // Format MySQL DATETIME ke datetime-local (YYYY-MM-DDTHH:mm)
    document.getElementById('deadline').value = data.deadline.replace(' ', 'T').substring(0, 16);
    document.getElementById('link_pengumpulan').value = data.link_pengumpulan || '';
    document.getElementById('status').value = data.status;
}
</script>

<?php include 'footer_admin.php'; ?>