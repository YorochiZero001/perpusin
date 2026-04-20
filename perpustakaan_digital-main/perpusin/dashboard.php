<?php 
session_start(); 
if(!isset($_SESSION['user'])) header("Location: login.php"); 
 $user = $_SESSION['user']; 
 $pageTitle = "Dashboard"; 
include 'inc/header.php'; 
?>
<div class="hero">
    <h1>Selamat datang, <?= htmlspecialchars($user['NamaLengkap']) ?>!</h1>
    <p>Di dashboard aplikasi perpustakaan Perpursin</p>
</div>
<section class="dashboard-links">
    <h2>Menu Utama</h2>
    <div class="books-container">
        <?php if($user['Role'] == 'admin'): ?>
            <a href="kelola_buku.php" class="book-card">
                <i class="fas fa-book" style="font-size: 3rem; color: var(--primary-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Kelola Buku</div>
                <div style="text-align:center; color: var(--text-secondary);">Tambah, edit, atau hapus data buku</div>
            </a>
            <a href="kelola_user.php" class="book-card">
                <i class="fas fa-users" style="font-size: 3rem; color: var(--secondary-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Kelola User</div>
                <div style="text-align:center; color: var(--text-secondary);">Tambahkan atau kelola akun pengguna</div>
            </a>
            <a href="kelola_ulasan.php" class="book-card">
                <i class="fas fa-comments" style="font-size: 3rem; color: var(--accent-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Kelola Ulasan</div>
                <div style="text-align:center; color: var(--text-secondary);">Lihat semua ulasan pengguna</div>
            </a>
            <a href="peminjaman.php" class="book-card">
                <i class="fas fa-hand-holding" style="font-size: 3rem; color: var(--primary-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Peminjaman</div>
                <div style="text-align:center; color: var(--text-secondary);">Kelola peminjaman dan pengembalian buku</div>
            </a>
        <?php elseif($user['Role'] == 'petugas'): ?>
            <a href="kelola_buku.php" class="book-card">
                <i class="fas fa-book" style="font-size: 3rem; color: var(--primary-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Kelola Buku</div>
                <div style="text-align:center; color: var(--text-secondary);">Tambah, edit, atau hapus data buku</div>
            </a>
            <a href="kelola_ulasan.php" class="book-card">
                <i class="fas fa-comments" style="font-size: 3rem; color: var(--accent-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Kelola Ulasan</div>
                <div style="text-align:center; color: var(--text-secondary);">Lihat semua ulasan pengguna</div>
            </a>
            <a href="peminjaman.php" class="book-card">
                <i class="fas fa-hand-holding" style="font-size: 3rem; color: var(--primary-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Peminjaman</div>
                <div style="text-align:center; color: var(--text-secondary);">Kelola peminjaman dan pengembalian buku</div>
            </a>
        <?php else: ?>
            <a href="index.php" class="book-card">
                <i class="fas fa-book-open" style="font-size: 3rem; color: var(--accent-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Katalog Buku</div>
                <div style="text-align:center; color: var(--text-secondary);">Lihat daftar dan detail buku</div>
            </a>
            <a href="riwayat_peminjaman.php" class="book-card">
                <i class="fas fa-history" style="font-size: 3rem; color: var(--secondary-color); display:block; text-align:center; margin-bottom: 15px;"></i>
                <div class="judul" style="text-align:center;">Riwayat Peminjaman</div>
                <div style="text-align:center; color: var(--text-secondary);">Lihat riwayat peminjaman Anda</div>
            </a>
        <?php endif; ?>
    </div>
</section>
<?php include 'inc/footer.php'; ?>