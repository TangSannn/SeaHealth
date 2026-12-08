<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi - SeHealth</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=6">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; margin-bottom: 30px;">
            <img src="Logo_Sehealth_Real.png" alt="SeHealth Logo" class="logo-img" style="width: 150px !important; height: auto; margin: 0 auto 15px;">
            <h2 style="color: white; font-size: 1.8rem; font-weight: 700; margin: 0;">SeHealth</h2>
        </div>
        <div class="nav-links">
            <a href="index.php" class="nav-item">
                <i data-lucide="home"></i> <span class="nav-text">Beranda</span>
            </a>
            <a href="physical.php" class="nav-item">
                <i data-lucide="activity"></i> <span class="nav-text">Cek Fisik</span>
            </a>
            <a href="consultation.php" class="nav-item active">
                <i data-lucide="message-circle"></i> <span class="nav-text">Konsultasi</span>
            </a>
            <a href="rage.php" class="nav-item">
                <i data-lucide="mic"></i> <span class="nav-text">Ruang Marah</span>
            </a>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="auth-btn" style="background: rgba(255,255,255,0.2);">
                <i data-lucide="log-out"></i> <span>Keluar</span>
            </a>
        <?php else: ?>
            <a href="login.php" class="auth-btn"><i data-lucide="user"></i> <span>Masuk / Daftar</span></a>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Nav -->
        <div class="page-nav">
            <a href="javascript:history.back()" class="nav-back"><i data-lucide="arrow-left"></i> Kembali</a>
            <a href="index.php" class="nav-home"><i data-lucide="home"></i> Beranda</a>
        </div>

        <h2 class="section-title">Konsultasi Profesional</h2>
        <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <!-- Static Logic for Demo -->
            <div
                style="background: white; padding: 30px; border-radius: 20px; text-align: center; border: 1px solid #eee;">
                <div
                    style="width: 80px; height: 80px; background: #eee; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
                    A</div>
                <h3>Dr. Andi Wijaya</h3>
                <p style="color: var(--primary);">Psikiater</p>
                <button class="btn-start-test"
                    style="background: var(--primary); color: white; width: 100%; margin-top: 20px;">Chat</button>
            </div>

            <div
                style="background: white; padding: 30px; border-radius: 20px; text-align: center; border: 1px solid #eee;">
                <div
                    style="width: 80px; height: 80px; background: #eee; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
                    S</div>
                <h3>Siti Rahma</h3>
                <p style="color: var(--primary);">Psikolog</p>
                <button class="btn-start-test"
                    style="background: var(--primary); color: white; width: 100%; margin-top: 20px;">Chat</button>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>

</html>