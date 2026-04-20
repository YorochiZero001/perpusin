<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>Perpursin</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="site-wrapper">
        <div class="bg-animation">
            <div class="gradient-sphere sphere-1"></div>
            <div class="gradient-sphere sphere-2"></div>
            <div class="gradient-sphere sphere-3"></div>
        </div>
        <header class="main-header">
            <div class="container header-content">
                <a href="index.php" class="logo"><i class="fas fa-book-open"></i><span>Perpursin</span></a>
                
                <nav class="main-nav">
                    <?php if(isset($_SESSION['user'])): $user_role = $_SESSION['user']['Role']; ?>
                        <a href="dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a>
                        <?php if ($user_role == 'admin' || $user_role == 'petugas'): ?>
                            <a href="kelola_buku.php"><i class="fas fa-book"></i> <span>Kelola Buku</span></a>
                            <a href="kelola_ulasan.php"><i class="fas fa-comments"></i> <span>Kelola Ulasan</span></a>
                            <a href="peminjaman.php"><i class="fas fa-hand-holding"></i> <span>Peminjaman</span></a>
                            <?php if ($user_role == 'admin'): ?>
                                <a href="kelola_user.php"><i class="fas fa-users"></i> <span>Kelola User</span></a>
                            <?php endif; ?>
                        <?php endif; ?>
                        <a href="index.php"><i class="fas fa-book-open"></i> <span>Katalog</span></a>
                    <?php else: ?>
                        <a href="index.php"><i class="fas fa-home"></i> <span>Beranda</span></a>
                        <a href="login.php"><i class="fas fa-sign-in-alt"></i> <span>Login</span></a>
                        <a href="register.php"><i class="fas fa-user-plus"></i> <span>Register</span></a>
                    <?php endif; ?>
                </nav>

                <div class="header-actions">
                    <div class="settings-btn" id="settingsBtn"><i class="fas fa-cog"></i></div>
                </div>
            </div>
            
            <div class="settings-panel" id="settingsPanel">
                <div class="settings-header">
                    <h3>Pengaturan</h3>
                    <button class="close-btn" id="closeSettings">&times;</button>
                </div>
                <div class="settings-body">
                    <?php if(isset($_SESSION['user'])): ?>
                        <!-- TOMBOL LOGOUT ADA DI SINI -->
                        <div class="setting-item">
                            <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                        <hr style="margin: 1.5rem 0; border: none; border-top: 1px solid var(--border-color);">
                    <?php endif; ?>
                    
                    <div class="setting-item">
                        <label for="darkModeToggle">Mode Gelap</label>
                        <label class="switch">
                            <input type="checkbox" id="darkModeToggle">
                            <span class="slider round"></span>
                        </label>
                    </div>
                    <div class="setting-item">
                        <label>Warna Tema</label>
                    </div>
                    <!-- PEMBAKAT UNTUK WARNA YAKN BISA DI-SCROLL -->
                    <div class="color-scroll-container">
                        <div class="color-options">
                            <div class="color-option active" data-color="default" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" title="Ungu"></div>
                            <div class="color-option" data-color="teal" style="background: linear-gradient(135deg, #0093E9 0%, #80D0C7 100%);" title="Biru Hijau"></div>
                            <div class="color-option" data-color="orange" style="background: linear-gradient(135deg, #FA8BFF 0%, #2BD2FF 52%, #2BFF88 90%);" title="Pelangi"></div>
                            <div class="color-option" data-color="red" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);" title="Pink Merah"></div>
                            <div class="color-option" data-color="green" style="background: linear-gradient(135deg, #0ba360 0%, #3cba92 100%);" title="Hijau"></div>
                            <div class="color-option" data-color="yellow" style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);" title="Kuning"></div>
                            <!-- TAMBAHKAN WARNA BARU DI SINI JIKA PERLU -->
                            <div class="color-option" data-color="purple" style="background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%);" title="Ungu Tua"></div>
                            <div class="color-option" data-color="blue" style="background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);" title="Biru Langit"></div>
                            <div class="color-option" data-color="pink" style="background: linear-gradient(135deg, #ee9ca7 0%, #ffdde1 100%);" title="Pink Lembut"></div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <main class="main-content">