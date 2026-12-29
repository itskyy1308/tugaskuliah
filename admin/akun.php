<?php
require_once 'cek_login.php';
require_once '../config/koneksi.php';

$pesan = '';

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id === (int)$_SESSION['admin_id']) {
        $pesan = '<div class="alert alert-warning">Kamu tidak bisa menghapus akun yang sedang digunakan!</div>';
    } else {
        mysqli_query($db, "DELETE FROM admin WHERE id_admin = $id");
        $pesan = '<div class="alert alert-success">Akun admin berhasil dihapus.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = mysqli_real_escape_string($db, trim($_POST['nama_lengkap']));
    $username = mysqli_real_escape_string($db, trim($_POST['username']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($db, "SELECT id_admin FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = '<div class="alert alert-danger">Username sudah digunakan, pilih yang lain.</div>';
    } else {
        mysqli_query($db, "INSERT INTO admin (nama_lengkap, username, password) VALUES ('$nama', '$username', '$password')");
        $pesan = '<div class="alert alert-success">Akun admin baru berhasil ditambahkan.</div>';
    }
}

$query = mysqli_query($db, "SELECT * FROM admin ORDER BY id_admin ASC");
include 'header_admin.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Akun Admin</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdmin">
        <i class="bi bi-person-plus me-1"></i>Tambah Admin
    </button>
</div>

<?= $pesan; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <?= htmlspecialchars($row['nama_lengkap']); ?>
                        <?php if ($row['id_admin'] == $_SESSION['admin_id']): ?>
                            <span class="badge bg-info text-dark ms-1">Kamu</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td class="small"><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                    <td>
                        <?php if ($row['id_admin'] != $_SESSION['admin_id']): ?>
                            <a href="akun.php?hapus=<?= $row['id_admin']; ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus akun admin ini?');">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAdmin" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Akun Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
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

<?php include 'footer_admin.php'; ?>