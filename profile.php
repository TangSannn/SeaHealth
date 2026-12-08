<?php
session_start();
require_once 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch History
$history = [];
try {
    $stmt = $conn->prepare("SELECT * FROM test_history WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Silent fail or log
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilku - SeHealth</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=6">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .profile-header {
            background: linear-gradient(135deg, #025961 0%, #2a9d8f 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(2, 89, 97, 0.2);
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: white;
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 700;
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .history-item {
            background: white;
            padding: 20px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #da080800;
            transition: transform 0.2s;
        }

        .history-item:hover {
            transform: translateX(5px);
            border-color: #eee;
        }

        .badge {
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-rage {
            background: #ffe5e5;
            color: #d62828;
        }

        .badge-phq9 {
            background: #e0f0ff;
            color: #0077b6;
        }

        .badge-gad7 {
            background: #e0fbf6;
            color: #025961;
        }

        .badge-stress {
            background: #fff4e6;
            color: #e76f51;
        }

        .badge-burnout {
            background: #f3e5f5;
            color: #9c27b0;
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
            <a href="index.php" class="nav-item">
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
        <a href="logout.php" class="auth-btn" style="background: rgba(255,255,255,0.2);">
            <i data-lucide="log-out"></i> <span>Keluar</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Nav -->
        <div class="page-nav">
            <a href="javascript:void(0)" onclick="handleBackNavigation()" class="nav-back"><i
                    data-lucide="arrow-left"></i> Kembali</a>
            <a href="javascript:void(0)" onclick="handleHomeNavigation('index.php')" class="nav-home"><i
                    data-lucide="home"></i> Beranda</a>
        </div>

        <script>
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
            // On Load Animation
            document.addEventListener('DOMContentLoaded', () => {
                const sidebar = document.querySelector('.sidebar');
                sidebar.classList.add('hidden');
                setTimeout(() => {
                    sidebar.classList.remove('hidden');
                }, 50);
            });
        </script>

        <!-- User Info -->
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($_SESSION['email'] ?? 'U', 0, 1)); ?>
            </div>
            <div>
                <h1 style="margin-bottom: 5px; font-size: 2rem;">
                    <?php echo explode('@', $_SESSION['email'])[0]; ?>
                </h1>
                <p style="opacity: 0.9; margin-bottom: 20px;">Member Sejak <?php echo date('Y'); ?></p>
                <div style="display: flex; gap: 10px;">
                    <div
                        style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                        <?php echo count($history); ?> Tes Selesai
                    </div>
                </div>
            </div>
        </div>

        <!-- History Section -->
        <h2 class="section-title">Riwayat Kesehatan Mental</h2>

        <?php if (empty($history)): ?>
            <div style="background: white; padding: 40px; border-radius: 20px; text-align: center; color: #888;">
                <i data-lucide="clipboard-list" style="width: 48px; height: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                <p>Belum ada riwayat tes. Yuk coba tes kesehatan mentalmu!</p>
                <a href="index.php" class="btn-start-test"
                    style="background: var(--primary); color: white; display: inline-block; margin-top: 15px; text-decoration: none;">Mulai
                    Tes</a>
            </div>
        <?php else: ?>
            <div class="history-list">
                <?php foreach ($history as $h):
                    $typeMap = [
                        'phq9' => 'Depresi (PHQ-9)',
                        'gad7' => 'Kecemasan (GAD-7)',
                        'stress' => 'Skala Stres',
                        'burnout' => 'Cek Burnout',
                        'rage' => 'Ruang Marah'
                    ];
                    $displayType = $typeMap[$h['test_type']] ?? ucfirst($h['test_type']);
                    $badgeClass = 'badge-' . $h['test_type'];
                    ?>
                    <div class="history-item">
                        <div style="display: flex; gap: 20px; align-items: center;">
                            <div
                                style="width: 50px; height: 50px; background: #f8fafc; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                <i data-lucide="<?php echo ($h['test_type'] == 'rage') ? 'mic' : 'file-text'; ?>"></i>
                            </div>
                            <div>
                                <h4 style="color: #333; font-size: 1.1rem; margin-bottom: 4px;"><?php echo $displayType; ?></h4>
                                <span style="font-size: 0.85rem; color: #999;">
                                    <?php echo date('d M Y, H:i', strtotime($h['created_at'])); ?>
                                </span>
                            </div>
                        </div>

                        <div style="text-align: right;">
                            <div class="badge <?php echo $badgeClass; ?>" style="margin-bottom: 5px; display: inline-block;">
                                <?php echo $h['result_label']; ?>
                            </div>
                            <div style="font-size: 0.9rem; color: #666;">
                                Skor: <strong><?php echo $h['score']; ?></strong>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>lucide.createIcons();</script>
</body>

</html>