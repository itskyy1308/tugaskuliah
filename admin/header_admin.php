<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Daftar Tugas Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shield-lock me-2"></i>Admin Panel
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="tugas.php">Kelola Tugas</a></li>
                <li class="nav-item"><a class="nav-link" href="matkul.php">Mata Kuliah</a></li>
                <li class="nav-item"><a class="nav-link" href="akun.php">Akun Admin</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <span class="text-light small me-2">Halo, <strong><?= htmlspecialchars($_SESSION['admin_nama']); ?></strong></span>
                <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm"><i class="bi bi-eye"></i> Lihat Web</a>
                <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin logout?');">Logout</a>
            </div>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">