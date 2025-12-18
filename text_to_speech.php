<?php
session_start();

if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

/* ---------- MP3 GENERATION (API PLACEHOLDER) ---------- */
if (isset($_POST['generate_mp3'])) {
    $text = trim($_POST['text']);
    $lang = $_POST['lang'];

    if ($text === '') {
        echo json_encode(['status' => 'error']);
        exit;
    }

    // 🔑 PUT YOUR API LOGIC HERE
    // Google / Azure TTS API call
    // Save MP3 and return file path

    $fakeFile = 'sample.mp3'; // demo
    $_SESSION['history'][] = $text;

    echo json_encode([
        'status' => 'success',
        'file' => $fakeFile
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>AI Text to Speech</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        /* ---------- GLOBAL ---------- */
        body {
            min-height: 100vh;
            background: radial-gradient(1200px circle at top left, #d3e2faff, #bcbcbcff);
            color: #e5e7eb;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont;
        }

        /* ---------- CARD ---------- */
        .card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow:
                0 30px 60px rgba(0, 0, 0, 0.6),
                inset 0 0 0 1px rgba(255, 255, 255, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow:
                0 45px 90px rgba(0, 0, 0, 0.75),
                inset 0 0 0 1px rgba(255, 255, 255, 0.06);
        }

        /* ---------- TEXTAREA ---------- */
        textarea {
            background: rgba(2, 6, 23, 0.65);
            color: #f8fafc;
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 16px;
            padding: 14px 16px;
            resize: none;
            transition: all 0.25s ease;
        }

        textarea::placeholder {
            color: #94a3b8;
        }

        textarea:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.35);
            background: rgba(2, 6, 23, 0.85);
        }

        /* ---------- RANGE SLIDERS ---------- */
        input[type="range"] {
            -webkit-appearance: none;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            border-radius: 10px;
            outline: none;
        }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #020617;
            border: 3px solid #38bdf8;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        input[type="range"]::-webkit-slider-thumb:hover {
            transform: scale(1.15);
        }

        /* ---------- RANGE LABEL ---------- */
        .range-label {
            font-size: 13px;
            font-weight: 600;
            color: #343c56ff;
            margin-bottom: 4px;
        }

        /* ---------- BUTTONS ---------- */
        .btn {
            border-radius: 14px;
            padding: 10px 18px;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: all 0.25s ease;
        }

        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
        }

        .btn-warning {
            background: linear-gradient(135deg, #facc15, #eab308);
            border: none;
            color: #020617;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            border: none;
        }

        .btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }

        /* ---------- SELECT ---------- */
        select.form-select {
            background: rgba(255, 255, 255, 0.93);
            color: #222a39ff;
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.25);
        }

        select.form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.35);
        }

        /* ---------- HISTORY LIST ---------- */
        .list-group-item {
            background: rgba(2, 6, 23, 0.6);
            border: 1px solid rgba(148, 163, 184, 0.15);
            color: #e5e7eb;
            border-radius: 12px;
            margin-bottom: 6px;
        }

        /* ---------- SMALL ANIMATION ---------- */
        @keyframes glow {
            0% {
                box-shadow: 0 0 0 rgba(56, 189, 248, 0);
            }

            100% {
                box-shadow: 0 0 18px rgba(56, 189, 248, 0.6);
            }
        }

        .btn-primary:focus {
            animation: glow 0.6s ease-out;
        }
    </style>
</head>

<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-lg p-4 rounded-4">
                    <h3 class="text-center mb-4">🔊 Text To Speech</h3>

                    <textarea id="text" class="form-control mb-3" rows="4" placeholder="Type Tamil or English text..."></textarea>

                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="range-label">Speed</label>
                            <input type="range" id="rate" min="0.5" max="2" step="0.1" value="1">
                        </div>
                        <div class="col">
                            <label class="range-label">Pitch</label>
                            <input type="range" id="pitch" min="0" max="2" step="0.1" value="1">
                        </div>
                        <div class="col">
                            <label class="range-label">Volume</label>
                            <input type="range" id="volume" min="0" max="1" step="0.1" value="1">
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mb-3">
                        <button class="btn btn-success" onclick="speak()"><i class="fa fa-play"></i></button>
                        <button class="btn btn-warning" onclick="pauseSpeech()"><i class="fa fa-pause"></i></button>
                        <button class="btn btn-danger" onclick="stopSpeech()"><i class="fa fa-stop"></i></button>
                        <button class="btn btn-primary" onclick="downloadMP3()"><i class="fa fa-download"></i></button>
                    </div>

                    <select id="voiceSelect" class="form-select mb-3"></select>

                    <?php if (!empty($_SESSION['history'])): ?>
                        <hr>
                        <h6>🕘 History</h6>
                        <ul class="list-group">
                            <?php foreach (array_reverse($_SESSION['history']) as $h): ?>
                                <li class="list-group-item bg-white text-dark"><?= htmlspecialchars($h) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <script>
        let voices = [];
        let isSpeaking = false;

        let words = [];
        let currentIndex = 0;
        let currentUtterance = null;

        /* ---------- LOAD VOICES ---------- */
        function loadVoices() {
            voices = speechSynthesis.getVoices();
            voiceSelect.innerHTML = '';
            voices.forEach((v, i) => {
                let opt = document.createElement('option');
                opt.value = i;
                opt.textContent = `${v.name} (${v.lang})`;
                voiceSelect.appendChild(opt);
            });
        }
        speechSynthesis.onvoiceschanged = loadVoices;
        loadVoices();

        /* ---------- LANGUAGE DETECT ---------- */
        function detectLang(text) {
            return /[அ-ஔ]/.test(text) ? 'ta-IN' : 'en-US';
        }

        /* ---------- START SPEAK ---------- */
        function speak() {
            const text = document.getElementById('text').value.trim();
            if (!text) return;

            speechSynthesis.cancel();

            words = text.split(/\s+/);
            currentIndex = 0;

            speakFromIndex();
        }

        /* ---------- SPEAK FROM INDEX ---------- */
        function speakFromIndex() {
            if (currentIndex >= words.length) {
                isSpeaking = false;
                return;
            }

            const chunk = words.slice(currentIndex).join(' ');
            const utter = new SpeechSynthesisUtterance(chunk);

            const selectedVoice = voices[voiceSelect.value];
            if (selectedVoice) utter.voice = selectedVoice;

            utter.lang = detectLang(chunk);
            utter.rate = parseFloat(rate.value);
            utter.pitch = parseFloat(pitch.value);
            utter.volume = parseFloat(volume.value);

            utter.onstart = () => isSpeaking = true;

            utter.onboundary = (e) => {
                if (e.name === 'word') {
                    currentIndex++;
                }
            };

            utter.onend = () => {
                isSpeaking = false;
            };

            currentUtterance = utter;
            speechSynthesis.speak(utter);
        }

        /* ---------- CONTROLS ---------- */
        function pauseSpeech() {
            speechSynthesis.pause();
        }

        function stopSpeech() {
            speechSynthesis.cancel();
            isSpeaking = false;
            currentIndex = 0;
        }

        /* ---------- LIVE CHANGE WITHOUT FULL RESTART ---------- */
        ['rate', 'pitch', 'volume'].forEach(id => {
            document.getElementById(id).addEventListener('input', () => {
                if (isSpeaking) {
                    speechSynthesis.cancel();
                    speakFromIndex(); // resume from current word
                }
            });
        });
    </script>
</body>

</html>