<?php
// Set zona waktu ke WIB
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tugas_kuliah";

$db = mysqli_connect($host, $user, $pass, $dbname);

if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

/**
 * Fungsi untuk menghasilkan label dan warna badge Bootstrap otomatis berdasarkan deadline
 */
function labelDeadline($deadline_datetime) {
    $sekarang = new DateTime();
    $deadline = new DateTime($deadline_datetime);
    
    // Hitung selisih hari berdasarkan tanggal kalender
    $hari_ini = new DateTime($sekarang->format('Y-m-d'));
    $hari_dl  = new DateTime($deadline->format('Y-m-d'));
    $diff     = $hari_ini->diff($hari_dl);
    $selisih_hari = (int)$diff->format('%r%a');

    // Jika jam deadline sudah lewat di waktu sekarang
    if ($deadline < $sekarang) {
        return ['teks' => 'Sudah lewat', 'warna' => 'danger', 'urgent' => false, 'lewat' => true];
    } elseif ($selisih_hari === 0) {
        return ['teks' => 'Hari ini (' . $deadline->format('H:i') . ')', 'warna' => 'danger', 'urgent' => true, 'lewat' => false];
    } elseif ($selisih_hari === 1) {
        return ['teks' => 'Besok (' . $deadline->format('H:i') . ')', 'warna' => 'warning text-dark', 'urgent' => true, 'lewat' => false];
    } elseif ($selisih_hari <= 3) {
        return ['teks' => $selisih_hari . ' hari lagi', 'warna' => 'warning text-dark', 'urgent' => true, 'lewat' => false];
    } else {
        return ['teks' => $selisih_hari . ' hari lagi', 'warna' => 'success', 'urgent' => false, 'lewat' => false];
    }
}

/**
 * Fungsi untuk menandai tugas yang baru ditambahkan (kurang dari 24 jam)
 */
function isTugasBaru($created_at) {
    $sekarang = time();
    $dibuat   = strtotime($created_at);
    return ($sekarang - $dibuat) <= 86400; // 86400 detik = 24 jam
}
?>