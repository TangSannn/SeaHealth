<?php
require_once 'db_connect.php';
session_start();

$error = '';
$success = '';

// Handle Login Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Login Logic
    $stmt = $conn->prepare("SELECT id, password, email FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $error = "Akun belum terdaftar";
    } else {
        // Verify Password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SeHealth</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=6">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            width: 400px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            text-align: center;
            position: relative;
        }

        .login-input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #eee;
            border-radius: 8px;
            outline: none;
            font-family: 'Outfit', sans-serif;
            background: #fdfdfd;
        }

        .input-group {
            text-align: left;
            margin-bottom: 5px;
            font-weight: 700;
            color: var(--primary);
            font-size: 0.9rem;
        }

        .password-container {
            position: relative;
            width: 100%;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-80%);
            cursor: pointer;
            color: #aaa;
        }

        .error-msg {
            background: #ffe5e5;
            color: #d62828;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="auth-sidebar sidebar">
        <div class="logo-container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; margin-bottom: 30px;">
            <img src="Logo_Sehealth_Real.png" alt="SeHealth Logo" class="logo-img" style="width: 150px !important; height: auto; margin: 0 auto 15px;">
            <h2 style="color: white; font-size: 1.8rem; font-weight: 700; margin: 0;">SeHealth</h2>
        </div>
        <p style="text-align: center; opacity: 0.8; line-height: 1.6;">
            Kesehatan mentalmu adalah prioritas utama kami. Masuk untuk melanjutkan.
        </p>
    </div>

    <!-- Main Content -->
    <div class="auth-main" style="position: relative;">
        <!-- Nav Buttons -->
        <div class="login-nav"
            style="position: absolute; top: 30px; right: 30px; display: flex; gap: 10px; z-index: 10;">
            <a href="javascript:void(0)" onclick="handleBackNavigation()" class="nav-back"><i
                    data-lucide="arrow-left"></i> Kembali</a>
            <a href="javascript:void(0)" onclick="handleHomeNavigation('index.php?from_auth=1')" class="nav-home"><i
                    data-lucide="home"></i> Beranda</a>
        </div>

        <div class="login-card">
            <h2 style="color: var(--primary); margin-bottom: 10px;">Selamat Datang</h2>
            <p style="color: #666; margin-bottom: 30px; font-size: 0.9rem;">Masuk atau Buat Akun Baru</p>

            <?php if ($error): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'reset_success'): ?>
                <div
                    style="background: #e0fbf6; color: #025961; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                    Password berhasil direset. Silakan login.</div>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group">Email</div>
                <input type="email" name="email" placeholder="nama@email.com" class="login-input" required>

                <div class="input-group">Password</div>
                <div class="password-container">
                    <input type="password" name="password" id="passwordInput" placeholder="********" class="login-input"
                        required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePassword()"></i>
                </div>

                <div style="text-align: right; margin-top: -10px; margin-bottom: 20px;">
                    <a href="forgot_password.php"
                        style="color: var(--primary); font-size: 0.85rem; font-weight: 600; text-decoration: none;">Lupa
                        Password?</a>
                </div>

                <button type="submit"
                    style="width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; margin-bottom: 30px;">
                    Masuk
                </button>

                <p style="color: #666; font-size: 0.9rem; margin-bottom: 10px;">Belum punya akun?</p>
                <a href="signup.php"
                    style="display: block; width: 100%; padding: 10px; background: white; color: var(--primary); border: 1px solid var(--primary); border-radius: 8px; font-weight: 700; cursor: pointer; text-decoration: none;">
                    Daftar Sekarang
                </a>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.querySelector('.toggle-password');

            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        // On Load - check if we should animate IN?
        // User request: "When pressing home button, navbar opens to left".
        // This implies on destination (Home), it enters? Or on Source (Login) it leaves? 
        // "Opens to left" usually implies appearing.

        // Let's implement: Click Home -> Sidebar Slides Out (Close) -> Navigate -> Home Slides In.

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

        // On Load Animation (Optional: Sidebar Enter)
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.add('hidden'); // Start hidden
            setTimeout(() => {
                sidebar.classList.remove('hidden'); // Slide In
            }, 50);
        });
    </script>
</body>

</html>