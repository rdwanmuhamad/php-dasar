<?php
require 'koneksi.php';

<<<<<<< HEAD
// Pastikan parameter id ada dan berupa angka
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    try {
        $koneksi = $pdo->prepare("DELETE FROM mahasiswa WHERE id = :id");
        $koneksi->execute(['id' => $id]);

        // Kembali ke halaman utama jika berhasil
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        // Menampilkan pesan error spesifik jika query gagal
        die("Gagal menghapus data: " . $e->getMessage());
    }
} else {
    die("Error: ID tidak ditemukan atau tidak valid.");
}
=======
$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: index.php");
exit;
>>>>>>> 7e5921539ccdc7bbf814879942b6b9d518d61ac0
?>