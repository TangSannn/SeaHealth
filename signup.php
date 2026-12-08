<?php
require_once 'db_connect.php';
session_start();

$error = '';
$success = false;

// Handle Signup Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password']; // Ambil input konfirmasi

    // Validasi sederhana
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Semua kolom wajib diisi.";
    } elseif ($password !== $confirm_password) {
        // Validasi kecocokan password
        $error = "Konfirmasi password tidak sesuai.";
    } else {
        try {
            // 1. Cek apakah email sudah terdaftar
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Email sudah terdaftar. Silakan gunakan email lain atau login.";
            } else {
                // 2. Hash Password & Insert Data
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
                if ($stmt->execute([$full_name, $email, $hashed_password])) {
                    $success = true;
                } else {
                    $error = "Terjadi kesalahan saat mendaftar.";
                }
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SeHealth</title>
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

        .success-container {
            text-align: center;
            padding: 20px 0;
        }
        
        .success-icon {
            width: 80px; 
            height: 80px; 
            background: #e0fbf6; 
            color: #025961; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 20px;
        }
    </style>
</head>

<body>
    <div class="auth-sidebar sidebar">
        <div class="logo-container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; margin-bottom: 30px;">
            <img src="Logo_Sehealth_Real.png" alt="SeHealth Logo" class="logo-img" style="width: 150px !important; height: auto; margin: 0 auto 15px;">
            <h2 style="color: white; font-size: 1.8rem; font-weight: 700; margin: 0;">SeHealth</h2>
        </div>
        <p style="text-align: center; opacity: 0.8; line-height: 1.6;">
            Bergabunglah dengan SeHealth. Perjalanan kesehatan mentalmu dimulai di sini.
        </p>
    </div>

    <div class="auth-main" style="position: relative;">
        <div class="login-nav"
            style="position: absolute; top: 30px; right: 30px; display: flex; gap: 10px; z-index: 10;">
            <a href="javascript:void(0)" onclick="handleBackNavigation()" class="nav-back"><i
                    data-lucide="arrow-left"></i> Kembali</a>
            <a href="javascript:void(0)" onclick="handleHomeNavigation('index.php')" class="nav-home"><i
                    data-lucide="home"></i> Beranda</a>
        </div>

        <div class="login-card">
            
            <?php if ($success): ?>
                <div class="success-container">
                    <div class="success-icon">
                        <i data-lucide="check" style="width: 40px; height: 40px;"></i>
                    </div>
                    <h2 style="color: var(--primary); margin-bottom: 10px;">Registrasi Berhasil!</h2>
                    <p style="color: #666; margin-bottom: 30px;">Akun Anda telah dibuat. Mengalihkan ke halaman login...</p>
                    
                    <a href="login.php" 
                       style="display: block; width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; text-decoration: none;">
                        Masuk Sekarang
                    </a>
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 3000); // Redirect setelah 3 detik
                </script>

            <?php else: ?>
                <h2 style="color: var(--primary); margin-bottom: 10px;">Buat Akun Baru</h2>
                <p style="color: #666; margin-bottom: 30px; font-size: 0.9rem;">Lengkapi data diri Anda</p>

                <?php if ($error): ?>
                    <div class="error-msg"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="input-group">Nama Lengkap</div>
                    <input type="text" name="full_name" placeholder="Nama Anda" class="login-input" 
                        value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>

                    <div class="input-group">Email</div>
                    <input type="email" name="email" placeholder="nama@email.com" class="login-input" 
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>

                    <div class="input-group">Password</div>
                    <div class="password-container">
                        <input type="password" name="password" id="passwordInput" placeholder="********" class="login-input" required>
                        <i data-lucide="eye" class="toggle-password" onclick="togglePassword('passwordInput', this)"></i>
                    </div>

                    <div class="input-group">Konfirmasi Password</div>
                    <div class="password-container">
                        <input type="password" name="confirm_password" id="confirmPasswordInput" placeholder="********" class="login-input" required>
                        <i data-lucide="eye" class="toggle-password" onclick="togglePassword('confirmPasswordInput', this)"></i>
                    </div>

                    <button type="submit"
                        style="width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; margin-bottom: 30px;">
                        Daftar Sekarang
                    </button>

                    <p style="color: #666; font-size: 0.9rem; margin-bottom: 10px;">Sudah punya akun?</p>
                    <a href="login.php"
                        style="display: block; width: 100%; padding: 10px; background: white; color: var(--primary); border: 1px solid var(--primary); border-radius: 8px; font-weight: 700; cursor: pointer; text-decoration: none;">
                        Masuk Disini
                    </a>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Fungsi toggle diperbarui agar bisa dipakai untuk kedua kolom password
        function togglePassword(inputId, iconElement) {
            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                iconElement.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                iconElement.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        function handleBackNavigation() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.add('hidden'); 
            setTimeout(() => {
                history.back();
            }, 500);
        }

        function handleHomeNavigation(url) {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.add('hidden'); 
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