<?php
require_once 'db_connect.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Password tidak cocok.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() == 0) {
            $error = "Email tidak ditemukan.";
        } else {
            // Update Password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
                $stmt->execute([$hashed_password, $email]);

                // Redirect to login with success (could be done via session parameter or just redirect)
                // For simplicity, let's just show success here or redirect.
                // Redirecting to login is best practice after password change.
                header("Location: login.php?msg=reset_success");
                exit;
            } catch (PDOException $e) {
                $error = "Gagal mereset password: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SeHealth</title>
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
            margin-bottom: 20px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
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
    <!-- Sidebar (Auth Style) -->
    <div class="auth-sidebar sidebar">
        <div class="logo-container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; margin-bottom: 30px;">
            <img src="Logo_Sehealth_Real.png" alt="SeHealth Logo" class="logo-img" style="width: 150px !important; height: auto; margin: 0 auto 15px;">
            <h2 style="color: white; font-size: 1.8rem; font-weight: 700; margin: 0;">SeHealth</h2>
        </div>
        <p style="text-align: center; opacity: 0.8; line-height: 1.6;">
            Reset password Anda dengan mudah dan aman. Masukkan email dan password baru Anda.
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
                <i data-lucide="key" style="width: 40px; height: 40px;"></i>
            </div>

            <h2 style="color: var(--primary); margin-bottom: 10px;">Reset Password</h2>
            <p style="color: #666; margin-bottom: 30px; font-size: 0.9rem;">
                Masukkan email Anda dan password baru untuk mereset password.
            </p>

            <?php if ($error): ?>
                <div class="error-msg">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group">Email</div>
                <input type="email" name="email" placeholder="nama@email.com" class="login-input" required>

                <div class="input-group">Password Baru</div>
                <div class="password-container">
                    <input type="password" name="password" id="pass1" placeholder="Minimal 6 karakter"
                        class="login-input" required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePass('pass1', this)"></i>
                </div>

                <div class="input-group">Konfirmasi Password Baru</div>
                <div class="password-container">
                    <input type="password" name="confirm_password" id="pass2" placeholder="Ketik ulang password baru"
                        class="login-input" required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePass('pass2', this)"></i>
                </div>

                <button type="submit"
                    style="width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">
                    Reset Password
                </button>
            </form>

            <p style="margin-top: 20px; font-size: 0.9rem; color: #666;">
                Ingat password Anda? <a href="login.php"
                    style="color: var(--primary); font-weight: 600; text-decoration: none;">Login di sini</a>
            </p>
        </div>
    </div>

    <script>
        lucide.createIcons();
        function togglePass(id, icon) {
            const input = document.getElementById(id);
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
</body>

</html>