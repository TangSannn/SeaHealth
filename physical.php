<?php
session_start();
$bmiParams = ['weight' => '', 'height' => ''];
$bmiResult = null;
$waterResult = null;
$tdeeResult = null;

// Handle BMI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate_bmi'])) {
    $weight = (float) $_POST['weight'];
    $height = (float) $_POST['height'];
    if ($weight > 0 && $height > 0) {
        $bmi = round($weight / (($height / 100) ** 2), 1);
        $bmiParams = ['weight' => $weight, 'height' => $height];
        $category = ($bmi < 18.5) ? 'Kurus' : (($bmi < 25) ? 'Normal' : 'Gemuk');
        $bmiResult = ['score' => $bmi, 'category' => $category];
    }
}

// Handle Water
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate_water'])) {
    $waterResult = round((float) $_POST['water_weight'] * 30);
}

// Handle TDEE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate_tdee'])) {
    $weight = (float) $_POST['tdee_weight'];
    $height = (float) $_POST['tdee_height'];
    $age = (int) $_POST['tdee_age'];
    $gender = $_POST['gender'];
    $activity = (float) $_POST['activity_level'];

    if ($weight > 0 && $height > 0 && $age > 0) {
        // Mifflin-St Jeor Equation
        if ($gender === 'male') {
            $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) + 5;
        } else {
            $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) - 161;
        }

        $tdeeResult = round($bmr * $activity);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Fisik - SeHealth</title>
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
            <a href="physical.php" class="nav-item active">
                <i data-lucide="activity"></i> <span class="nav-text">Cek Fisik</span>
            </a>
            <a href="consultation.php" class="nav-item">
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

        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: var(--primary); font-weight: 700;">Cek Kesehatan Fisik</h1>
            <p style="color: #666;">Alat sederhana untuk memeriksa kondisi fisikmu.</p>
        </div>

        <!-- Calculator Grid -->
        <div class="calc-grid">

            <!-- BMI Calculator -->
            <div class="calc-card">
                <h3 class="calc-title">Kalkulator BMI</h3>
                <form method="POST" style="margin-top: 10px;">
                    <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                        <input type="number" name="weight" placeholder="Berat (kg)"
                            style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #eee; outline: none; background: #f8f9fa;"
                            value="<?php echo $bmiParams['weight']; ?>" required>
                        <input type="number" name="height" placeholder="Tinggi (cm)"
                            style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #eee; outline: none; background: #f8f9fa;"
                            value="<?php echo $bmiParams['height']; ?>" required>
                    </div>
                    <button type="submit" name="calculate_bmi" class="calc-btn btn-bmi">Hitung BMI</button>
                </form>
                <?php if ($bmiResult): ?>
                    <div style="margin-top: 15px; text-align: center;">
                        <strong><?php echo $bmiResult['score']; ?></strong> - <?php echo $bmiResult['category']; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Water Intake -->
            <div class="calc-card">
                <h3 class="calc-title">Target Minum Air</h3>
                <form method="POST">
                    <input type="number" name="water_weight" placeholder="Berat Badan (kg)"
                        style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #eee; outline: none; background: #f8f9fa; margin-bottom: 15px;"
                        required>
                    <button type="submit" name="calculate_water" class="calc-btn btn-water">Hitung Kebutuhan</button>
                </form>
                <?php if ($waterResult): ?>
                    <div style="margin-top: 15px; text-align: center;">
                        Target: <strong><?php echo $waterResult; ?> ml</strong> per hari
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- TDEE Calculator (Full Width) -->
        <div class="calc-card" style="max-width: 800px; margin: 0 auto; height: auto;">
            <h3 class="calc-title">Kalkulator TDEE (Kalori Harian)</h3>
            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div style="grid-column: span 2;">
                    <label><input type="radio" name="gender" value="male" checked> Pria</label> &nbsp;
                    <label><input type="radio" name="gender" value="female"> Wanita</label>
                </div>

                <input type="number" name="tdee_weight" placeholder="Berat (kg)" required
                    style="padding: 10px; border: 1px solid #eee; border-radius: 8px; width: 100%;">
                <input type="number" name="tdee_height" placeholder="Tinggi (cm)" required
                    style="padding: 10px; border: 1px solid #eee; border-radius: 8px; width: 100%;">
                <input type="number" name="tdee_age" placeholder="Umur" required
                    style="padding: 10px; border: 1px solid #eee; border-radius: 8px; width: 100%;">

                <select name="activity_level"
                    style="padding: 10px; border: 1px solid #eee; border-radius: 8px; width: 100%;">
                    <option value="1.2">Tidak Aktif (Jarang olahraga)</option>
                    <option value="1.375">Aktif Ringan (1-3 hari/minggu)</option>
                    <option value="1.55">Aktif Sedang (3-5 hari/minggu)</option>
                    <option value="1.725">Sangat Aktif (6-7 hari/minggu)</option>
                </select>

                <div style="grid-column: span 2;">
                    <button type="submit" name="calculate_tdee" class="calc-btn"
                        style="width: 100%; background: linear-gradient(135deg, #FF9F1C 0%, #FFBF69 100%);">Hitung
                        Kebutuhan Kalori</button>
                    <!-- Custom color for differentiation or stick to standard -->
                </div>
            </form>

            <?php if ($tdeeResult): ?>
                <div
                    style="margin-top: 20px; text-align: center; padding: 15px; background: #fffbe6; border-radius: 12px; color: #b7791f;">
                    Kebutuhan Kalori Harianmu: <br>
                    <strong style="font-size: 1.5rem;"><?php echo number_format($tdeeResult); ?> kkal</strong>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>

</html>