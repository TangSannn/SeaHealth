<?php
require_once 'db_connect.php';
session_start();

// Handle AJAX Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_rage'])) {
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Login required']);
        exit;
    }

    $score = (int) $_POST['score'];
    $label = $_POST['label'];

    try {
        $stmt = $conn->prepare("INSERT INTO test_history (user_id, test_type, score, result_label, created_at) VALUES (?, 'rage', ?, ?, NOW())");
        $stmt->execute([$_SESSION['user_id'], $score, $label]);
        echo json_encode(['status' => 'success']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Marah - SeHealth</title>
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
            <a href="consultation.php" class="nav-item">
                <i data-lucide="message-circle"></i> <span class="nav-text">Konsultasi</span>
            </a>
            <a href="rage.php" class="nav-item active">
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
    <div class="main-content" style="text-align: center;">
        <!-- Page Nav -->
        <div class="page-nav"> <!-- Centered for rage room -->
            <a href="javascript:history.back()" class="nav-back"><i data-lucide="arrow-left"></i> Kembali</a>
            <a href="index.php" class="nav-home"><i data-lucide="home"></i> Beranda</a>
        </div>

        <h1 style="color: var(--primary); font-weight: 700; margin-top: 20px;">Ruang Marah (Rage Room)</h1>
        <p style="color: #666; max-width: 600px; margin: 10px auto;">
            Lepaskan stresmu! Teriaklah sekencang mungkin. Sistem akan menyimpan hasil teriakanmu otomatis jika kamu
            diam selama 2 detik.
        </p>

        <div class="rage-box">
            <div id="volumeDisplay" class="rage-percentage">0%</div>
        </div>

        <button id="startBtn" class="btn-scream" style="margin: 0 auto;">
            <i data-lucide="mic"></i> Mulai Teriak
        </button>

        <p id="statusText" style="margin-top: 20px; font-weight: 600; color: var(--primary); min-height: 24px;">
            <!-- Status Text -->
        </p>

    </div>

    <script>
        lucide.createIcons();

        const startBtn = document.getElementById('startBtn');
        const volumeDisplay = document.getElementById('volumeDisplay');
        const statusText = document.getElementById('statusText');

        let audioContext;
        let analyser;
        let microphone;
        let javascriptNode;
        let isRunning = false;

        let maxVolume = 0;
        let silenceTimer = null;
        let silenceDuration = 2000; // 2 seconds

        startBtn.addEventListener('click', async () => {
            if (isRunning) {
                stopRecording(true);
                return;
            }

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                audioContext = new AudioContext();
                analyser = audioContext.createAnalyser();
                javascriptNode = audioContext.createScriptProcessor(2048, 1, 1);

                microphone = audioContext.createMediaStreamSource(stream);
                microphone.connect(analyser);
                analyser.connect(javascriptNode);
                javascriptNode.connect(audioContext.destination);

                analyser.smoothingTimeConstant = 0.8;
                analyser.fftSize = 1024;

                isRunning = true;
                maxVolume = 0;
                startBtn.innerHTML = '<i data-lucide="octagon"></i> Berhenti';
                startBtn.style.background = '#e76f51';
                statusText.innerText = "Mendengarkan...";
                statusText.style.color = "var(--primary)";
                lucide.createIcons();

                javascriptNode.onaudioprocess = function () {
                    const array = new Uint8Array(analyser.frequencyBinCount);
                    analyser.getByteFrequencyData(array);
                    let values = 0;
                    const length = array.length;
                    for (let i = 0; i < length; i++) { values += array[i]; }
                    const average = values / length;
                    // Reduced sensitivity: Multiplier changed from 2.0 to 0.8
                    const volume = Math.min(Math.round(average * 0.8), 100);

                    // Update UI
                    volumeDisplay.innerText = volume + "%";

                    if (volume > maxVolume) maxVolume = volume;

                    // Color logic
                    if (volume > 80) { volumeDisplay.style.color = "#d62828"; statusText.innerText = "PECAH!! 💥"; }
                    else if (volume > 40) { volumeDisplay.style.color = "#e76f51"; statusText.innerText = "Teriak Lantang!"; }
                    else { volumeDisplay.style.color = "var(--primary)"; statusText.innerText = "..."; }

                    // Silence Detection
                    if (volume > 10) {
                        // User is making noise, clear timer
                        if (silenceTimer) clearTimeout(silenceTimer);
                        silenceTimer = null;
                    } else {
                        // Silence
                        if (!silenceTimer) {
                            silenceTimer = setTimeout(() => {
                                stopRecording(false); // Auto stop
                            }, silenceDuration);
                        }
                    }
                };
            } catch (err) {
                alert("Izin mikrofon diperlukan.");
            }
        });

        function stopRecording(manual) {
            if (!isRunning) return;

            // Clean up Audio
            if (microphone) microphone.disconnect();
            if (analyser) analyser.disconnect();
            if (javascriptNode) javascriptNode.disconnect();
            if (audioContext) audioContext.close();
            if (silenceTimer) clearTimeout(silenceTimer);

            isRunning = false;
            startBtn.innerHTML = '<i data-lucide="mic"></i> Mulai Teriak Lagi';
            startBtn.style.background = 'var(--primary)';
            lucide.createIcons();

            // Determine Label
            let label = "Hening";
            if (maxVolume > 80) label = "PECAH!!";
            else if (maxVolume > 40) label = "Teriak Lantang";
            else label = "Malu-malu";

            statusText.innerText = manual ? "Dihentikan Manual. Skor: " + maxVolume + "% (" + label + ")"
                : "Hening Terdeteksi. Skor: " + maxVolume + "% (" + label + ")";

            volumeDisplay.innerText = maxVolume + "%";

            // Save to DB via AJAX
            saveToDB(maxVolume, label);
        }

        function saveToDB(score, label) {
            const formData = new FormData();
            formData.append('save_rage', '1');
            formData.append('score', score);
            formData.append('label', label);

            fetch('rage.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        const originalText = statusText.innerText;
                        statusText.innerText = originalText + " [Tersimpan]";
                    } else if (data.message === 'Login required') {
                        alert("Hasil tidak tersimpan. Silakan login terlebih dahulu.");
                    }
                })
                .catch(err => console.error(err));
        }
    </script>
</body>

</html>