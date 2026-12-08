<?php
require_once 'db_connect.php';
session_start();

// --- Assessment Logic ---
$assessments = [
    'phq9' => [
        'title' => 'PHQ-9 (Depresi)',
        'description' => 'Kuesioner Kesehatan Pasien-9 untuk skrining depresi.',
        'questions' => [
            "Kurang berminat atau bergairah dalam melakukan apapun?",
            "Merasa murung, sedih, atau putus asa?",
            "Sulit tidur atau tidur nyenyak, atau terlalu banyak tidur?",
            "Merasa lelah atau kurang bertenaga?",
            "Kurang nafsu makan atau terlalu banyak makan?",
            "Kurang percaya diri — atau merasa bahwa Anda adalah orang yang gagal atau telah mengecewakan diri sendiri atau keluarga?",
            "Sulit berkonsentrasi pada sesuatu, misalnya membaca koran atau menonton televisi?",
            "Bergerak atau berbicara sangat lambat sehingga orang lain memperhatikannya? Atau sebaliknya - sangat gelisah atau tidak bisa diam lebih dari biasanya?",
            "Merasa lebih baik mati atau ingin melukai diri sendiri dengan cara apapun?"
        ],
        'maxScore' => 27
    ],
    'gad7' => [
        'title' => 'GAD-7 (Kecemasan)',
        'description' => 'Skrining gangguan kecemasan umum.',
        'questions' => ["Merasa gugup, cemas, atau gelisah?", "Tidak mampu menghentikan atau mengendalikan kekhawatiran?", "Terlalu mengkhawatirkan berbagai hal?", "Sulit untuk bersantai?", "Sangat gelisah sehingga sulit untuk duduk diam?", "Mudah menjadi kesal atau jengkel?", "Merasa takut seolah-olah sesuatu yang buruk akan terjadi?"],
        'maxScore' => 21
    ],
    'stress' => [
        'title' => 'Skala Stres',
        'description' => 'Mengukur tingkat stres yang dirasakan.',
        'questions' => ["Marah karena sesuatu yang tidak terduga terjadi?", "Merasa tidak mampu mengendalikan hal-hal penting dalam hidup?", "Merasa gelisah dan tertekan?", "Merasa tidak mampu menangani masalah pribadi?", "Merasa bahwa segala sesuatu tidak berjalan sesuai keinginan?", "Merasa tidak dapat mengatasi segala hal yang harus dilakukan?", "Merasa kesulitan menumpuk begitu tinggi sehingga tidak dapat mengatasinya?"],
        'maxScore' => 28
    ],
    'burnout' => [
        'title' => 'Cek Burnout',
        'description' => 'Mengecek tanda-tanda kelelahan kerja.',
        'questions' => ["Saya merasa lelah secara emosional karena pekerjaan saya.", "Saya merasa lelah saat bangun pagi dan harus menghadapi pekerjaan lagi.", "Saya merasa bekerja terlalu keras.", "Saya merasa frustrasi dengan pekerjaan saya.", "Saya merasa tidak peduli dengan apa yang terjadi pada rekan kerja saya.", "Saya merasa tidak bertenaga.", "Saya merasa pekerjaan saya tidak berarti.", "Saya menjadi lebih sinis tentang apakah pekerjaan saya memiliki kontribusi.", "Saya meragukan kemampuan saya untuk melakukan pekerjaan dengan baik.", "Saya merasa tidak dihargai di tempat kerja."],
        'maxScore' => 40
    ]
];

function getResultLabel($type, $score)
{
    if ($type === 'phq9') {
        if ($score <= 4)
            return 'Minimal/Tidak Ada';
        if ($score <= 9)
            return 'Depresi Ringan';
        if ($score <= 14)
            return 'Depresi Sedang';
        if ($score <= 19)
            return 'Depresi Sedang-Berat';
        return 'Depresi Berat';
    }
    if ($type === 'gad7') {
        if ($score <= 4)
            return 'Minimal';
        if ($score <= 9)
            return 'Kecemasan Ringan';
        if ($score <= 14)
            return 'Kecemasan Sedang';
        return 'Kecemasan Berat';
    }
    if ($type === 'stress')
        return ($score <= 13) ? 'Stres Ringan' : (($score <= 26) ? 'Stres Sedang' : 'Stres Berat');
    return ($score <= 30) ? 'Burnout Rendah' : 'Burnout Tinggi';
}

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_assessment'])) {
    $type = $_POST['test_type'];
    // Handle array answers properly
    $answers = $_POST['answers'] ?? [];
    $score = array_sum($answers);
    $label = getResultLabel($type, $score);
    $result = ['score' => $score, 'label' => $label, 'type' => $type];

    if (isset($conn) && isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("INSERT INTO test_history (user_id, test_type, score, result_label, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$_SESSION['user_id'], $type, $score, $label]);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeHealth Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=6">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Custom Form Styles form Index Only */
        .option-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .radio-input {
            display: none;
        }

        .radio-label {
            padding: 10px 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.2s;
            color: #666;
        }

        .radio-input:checked+.radio-label {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            font-weight: 600;
        }

        .question-text {
            font-weight: 500;
            color: var(--text-color);
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .question-block {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; margin-bottom: 30px;">
            <img src="Logo_Sehealth_Real.png" alt="SeHealth Logo" class="logo-img" style="width: 150px !important; height: auto; margin: 0 auto 15px;">
            <h2 style="color: white; font-size: 1.8rem; font-weight: 700; margin: 0;">SeHealth</h2>
        </div>
        <div class="nav-links">
            <a href="index.php" class="nav-item active">
                <i data-lucide="home"></i> <span class="nav-text">Beranda</span>
            </a>
            <a href="physical.php" class="nav-item">
                <i data-lucide="activity"></i> <span class="nav-text">Cek Fisik</span>
            </a>
            <a href="consultation.php" class="nav-item">
                <i data-lucide="message-circle"></i> <span class="nav-text">Konsultasi</span>
            </a>
            <a href="rage.php" class="nav-item">
                <i data-lucide="mic"></i> <span class="nav-text">Ruang Marah</span>
            </a>
        </div>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="auth-btn" style="background: rgba(255,255,255,0.2);">
                <i data-lucide="log-out"></i> <span>Keluar</span>
            </a>
        <?php else: ?>
            <a href="javascript:void(0)" onclick="handleAuthNavigation('login.php')" class="auth-btn">
                <i data-lucide="user"></i> <span>Masuk / Daftar</span>
            </a>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Top Header -->
        <div class="top-header">
            <div class="greeting">
                <h1>Hi, <?php echo isset($_SESSION['email']) ? explode('@', $_SESSION['email'])[0] : 'Teman'; ?></h1>
                <p>Selamat Pagi, apa kabar hari ini?</p>
            </div>
            <div class="search-bar" style="position: relative;">
                <input type="text" id="searchInput" placeholder="Cari aktivitas..." onkeyup="searchMenu()">
                <div id="searchResults" class="search-dropdown"></div>
            </div>
        </div>

        <style>
            .search-dropdown {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: white;
                border: 1px solid #eee;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                display: none;
                z-index: 1000;
                overflow: hidden;
                margin-top: 5px;
            }
            .search-item {
                display: block;
                padding: 12px 20px;
                text-decoration: none;
                color: #555;
                font-weight: 500;
                border-bottom: 1px solid #f9f9f9;
                transition: background 0.2s;
                cursor: pointer;
            }
            .search-item:hover {
                background: #f0f7f8;
                color: var(--primary);
            }
            .search-item:last-child {
                border-bottom: none;
            }
        </style>

        <script>
            const menuItems = [
                { name: "Ruang Marah", link: "rage.php" },
                { name: "Konsultasi", link: "consultation.php" },
                { name: "Cek Fisik", link: "physical.php" },
                { name: "Profilku", link: "profile.php" },
                { name: "Depresi (PHQ-9)", action: "phq9" },
                { name: "Kecemasan (GAD-7)", action: "gad7" },
                { name: "Skala Stres", action: "stress" },
                { name: "Cek Burnout", action: "burnout" }
            ];

            function searchMenu() {
                const input = document.getElementById('searchInput');
                const filter = input.value.toUpperCase();
                const container = document.getElementById('searchResults');
                container.innerHTML = '';

                if (filter.length === 0) {
                    container.style.display = 'none';
                    return;
                }

                let hasMatch = false;
                menuItems.forEach(item => {
                    if (item.name.toUpperCase().includes(filter)) {
                        hasMatch = true;
                        const div = document.createElement('div');
                        div.className = 'search-item';
                        div.innerText = item.name;
                        div.onclick = function() {
                            if (item.link) {
                                window.location.href = item.link;
                            } else if (item.action) {
                                openTab(item.action); // Switch tab
                                document.getElementById('assessments').scrollIntoView({ behavior: 'smooth' }); // Scroll
                                container.style.display = 'none';
                                input.value = '';
                            }
                        };
                        container.appendChild(div);
                    }
                });

                container.style.display = hasMatch ? 'block' : 'none';
            }

            // Close search when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.search-bar')) {
                    document.getElementById('searchResults').style.display = 'none';
                }
            });
        </script>

        <!-- Activities Section -->
        <h2 class="section-title">Aktivitas</h2>
        <div class="card-grid">
            <a href="rage.php" class="card card-rage">
                <div class="card-icon"><i data-lucide="mic"></i></div>
                <span class="card-title">Ruang Marah</span>
            </a>
            <a href="consultation.php" class="card card-consult">
                <div class="card-icon"><i data-lucide="user-plus"></i></div>
                <span class="card-title">Konsultasi</span>
            </a>
            <a href="physical.php" class="card card-physic">
                <div class="card-icon"><i data-lucide="activity"></i></div>
                <span class="card-title">Cek Fisik</span>
            </a>
            <a href="profile.php" class="card card-profile">
                <div class="card-icon"><i data-lucide="book-open"></i></div>
                <span class="card-title">Profilku</span>
            </a>
        </div>

        <!-- Helper Text -->
        <h2 class="section-title">Mulai Tes Kesehatan Mental</h2>
        <p style="color: #666; margin-bottom: 20px;">Pilih tes di bawah ini untuk mengetahui kondisimu.</p>

        <!-- Assessment Section -->
        <div id="assessments" class="assessments-section">
            <div class="tabs">
                <?php foreach ($assessments as $key => $val): ?>
                    <button class="tab-btn <?php echo ($key == 'phq9') ? 'active' : ''; ?>" id="btn-<?php echo $key; ?>"
                        onclick="openTab('<?php echo $key; ?>')">
                        <?php echo $val['title']; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="assessment-container"
                style="background: white; padding: 40px; border-radius: 20px; border: 1px solid #eee; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                <?php foreach ($assessments as $key => $val): ?>
                    <div id="tab-<?php echo $key; ?>" class="tab-content"
                        style="display: <?php echo ($key == 'phq9') ? 'block' : 'none'; ?>;">

                        <h3 style="margin-bottom: 5px; color: var(--primary);"><?php echo $val['title']; ?></h3>
                        <p style="margin-bottom: 30px; font-size: 0.95rem; color: #888;"><?php echo $val['description']; ?>
                        </p>

                        <form method="POST">
                            <input type="hidden" name="test_type" value="<?php echo $key; ?>">

                            <?php foreach ($val['questions'] as $idx => $q): ?>
                                <div class="question-block">
                                    <p class="question-text"><?php echo ($idx + 1) . ". " . $q; ?></p>
                                    <div class="option-group">
                                        <!-- Radio 0 -->
                                        <input type="radio" id="q<?php echo $key . $idx; ?>_0" name="answers[<?php echo $idx; ?>]"
                                            value="0" class="radio-input" required>
                                        <label for="q<?php echo $key . $idx; ?>_0" class="radio-label">Tidak pernah</label>

                                        <!-- Radio 1 -->
                                        <input type="radio" id="q<?php echo $key . $idx; ?>_1" name="answers[<?php echo $idx; ?>]"
                                            value="1" class="radio-input">
                                        <label for="q<?php echo $key . $idx; ?>_1" class="radio-label">Beberapa hari</label>

                                        <!-- Radio 2 -->
                                        <input type="radio" id="q<?php echo $key . $idx; ?>_2" name="answers[<?php echo $idx; ?>]"
                                            value="2" class="radio-input">
                                        <label for="q<?php echo $key . $idx; ?>_2" class="radio-label">Lebih dari separuh</label>

                                        <!-- Radio 3 -->
                                        <input type="radio" id="q<?php echo $key . $idx; ?>_3" name="answers[<?php echo $idx; ?>]"
                                            value="3" class="radio-input">
                                        <label for="q<?php echo $key . $idx; ?>_3" class="radio-label">Hampir setiap hari</label>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <button type="submit" name="submit_assessment" class="btn-start-test"
                                style="background: var(--primary); color: white; width: 100%; padding: 15px; font-size: 1.1rem;">
                                Lihat Hasil Tes
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($result): ?>
            <div
                style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; display: flex; align-items: center; justify-content: center;">
                <div
                    style="background: white; padding: 40px; border-radius: 20px; text-align: center; max-width: 400px; width: 90%;">
                    <h3 style="color: #666; font-weight: normal;">Hasil
                        <?php echo $assessments[$result['type']]['title']; ?> Kamu:</h3>
                    <h1 style="font-size: 3.5rem; color: var(--primary); margin: 20px 0; font-weight: 700;">
                        <?php echo $result['score']; ?></h1>
                    <div
                        style="background: #fff4e6; color: #e76f51; padding: 10px 20px; border-radius: 50px; display: inline-block; font-weight: 700;">
                        <?php echo $result['label']; ?>
                    </div>
                    <p style="margin-top: 20px; color: #666; font-size: 0.9rem;">
                        Jangan ragu untuk konsultasi jika kamu merasa butuh bantuan.
                    </p>
                    <button onclick="this.parentElement.parentElement.style.display='none'" class="btn-start-test"
                        style="background: var(--primary); color: white; margin-top: 25px; width: 100%;">Kembali</button>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script>
        lucide.createIcons();
        function openTab(id) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
            // Remove active class from buttons
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));

            // Show selected
            document.getElementById('tab-' + id).style.display = 'block';
            document.getElementById('btn-' + id).classList.add('active');
        }
        // Sidebar Animation Script - Only if coming from Auth
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.querySelector('.sidebar');
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.has('from_auth')) {
                // Start Hidden then Slide In
                sidebar.classList.add('hidden');
                setTimeout(() => {
                    sidebar.classList.remove('hidden');
                }, 50);
                
                // Clean URL
                const url = new URL(window.location);
                url.searchParams.delete('from_auth');
                window.history.replaceState({}, '', url);
            }
        });

        // Ensure sidebar is visible when returning from history (bfcache)
        window.addEventListener('pageshow', (event) => {
            const sidebar = document.querySelector('.sidebar');
            // If the page was restored from cache or just navigated back
            if (event.persisted || performance.getEntriesByType("navigation")[0].type === "back_forward") {
                 sidebar.classList.remove('hidden');
            }
        });

        function handleAuthNavigation(url) {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.add('hidden'); // Slide Out (Close to Left)
            setTimeout(() => {
                window.location.href = url;
            }, 500); // Wait for animation
        }
    </script>
</body>

</html>