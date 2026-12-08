<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SeHealth</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=6">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .login-card {
            background: white;
            padding: 50px;
            border-radius: 20px;
            width: 400px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            text-align: center;
            position: relative;
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
    </style>
</head>

<body>
    <!-- Sidebar (Auth Style) -->
    <div class="auth-sidebar sidebar">
        <div class="logo-container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; margin-bottom: 30px;">
            <img src="Logo_Sehealth_Real.png" alt="SeHealth Logo" class="logo-img" style="width: 150px !important; height: auto; margin: 0 auto 15px;">
            <h2 style="color: white; font-size: 1.8rem; font-weight: 700; margin: 0;">SeHealth</h2>
        </div>
        <p style="text-align: center; opacity: 0.8; line-height: 1.6;">
            Jangan khawatir! Kami akan membantu Anda mereset password dengan mudah dan aman.
        </p>
    </div>

    <!-- Main Content -->
    <div class="auth-main" style="position: relative;">
        <!-- Nav Buttons -->
        <div class="login-nav"
            style="position: absolute; top: 30px; right: 30px; display: flex; gap: 10px; z-index: 10;">
            <a href="login.php" class="nav-back"><i data-lucide="arrow-left"></i> Kembali ke Login</a>
            <a href="index.php" class="nav-home"><i data-lucide="home"></i> Beranda</a>
        </div>

        <div class="login-card">
            <div class="icon-circle">
                <i data-lucide="lock" style="width: 40px; height: 40px;"></i>
            </div>

            <h2 style="color: var(--primary); margin-bottom: 10px;">Lupa Password?</h2>
            <p style="color: #666; margin-bottom: 30px; font-size: 0.9rem; line-height: 1.5;">
                Klik tombol di bawah untuk langsung ke halaman reset password.
            </p>

            <a href="reset_password.php"
                style="display: block; width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; text-decoration: none; margin-bottom: 20px;">
                Reset Password Sekarang
            </a>

            <p style="font-size: 0.9rem; color: #666;">
                Ingat password Anda? <a href="login.php"
                    style="color: var(--primary); font-weight: 600; text-decoration: none;">Login di sini</a>
            </p>
        </div>
    </div>

    <script>
        lucide.createIcons();
        function handleBackNavigation() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.add('hidden'); // Close
            setTimeout(() => {
                history.back();
            }, 500);
        }

        function handleHomeNavigation(url) {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.add('hidden'); // Close
            setTimeout(() => {
                window.location.href = url;
            }, 500);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.add('hidden');
            setTimeout(() => {
                sidebar.classList.remove('hidden');
            }, 50);
        });
    </script>
</body>

</html>