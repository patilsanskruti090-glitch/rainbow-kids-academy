<?php
// --- 1. COLORING BOOK DATA ---
$pages = [
    'apple'     => 'https://www.clker.com/cliparts/v/m/L/V/S/E/apple-outline-hi.png',
    'butterfly' => 'https://www.clker.com/cliparts/m/0/9/c/11949847621008082834butterfly_outline_01.svg.med.png',
    'lion'      => 'https://www.clker.com/cliparts/C/9/Z/O/F/X/lion-outline-hi.png',
    'flower'    => 'https://www.clker.com/cliparts/6/c/c/c/1194984807436066266flower_outline_01.svg.med.png',
];

$selected_page = isset($_GET['page']) ? $_GET['page'] : 'apple';
$current_img = $pages[$selected_page];

$colors = [
    '#FF595E' => 'Red',
    '#FF924C' => 'Orange',
    '#FFCA3A' => 'Yellow',
    '#8AC926' => 'Green',
    '#1982C4' => 'Blue',
    '#6A4C93' => 'Purple',
    '#FF85A1' => 'Pink',
    '#8B4513' => 'Brown',
    '#333333' => 'Black',
    '#FFFFFF' => 'Eraser'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magic Coloring Book 🖍️</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink: #FF85A1; --blue: #4D96FF; --yellow: #FFD93D; --bg: #FFFDF5;
        }

        body {
            font-family: 'Fredoka', sans-serif;
            background: var(--bg);
            margin: 0; padding: 20px;
            text-align: center;
            overflow-x: hidden;
        }

        /* --- 🌈 RAINBOW HEADER --- */
        h1 {
            background: linear-gradient(to right, #FF595E, #FFCA3A, #8AC926, #1982C4, #6A4C93);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 3rem;
            margin-bottom: 10px;
        }

        /* --- LAYOUT --- */
        .main-studio {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* --- SIDEBAR: CHOOSE IMAGE --- */
        .sidebar {
            background: white;
            padding: 20px;
            border-radius: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            width: 200px;
        }

        .thumb {
            width: 100%;
            height: 100px;
            border: 3px solid #eee;
            border-radius: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            transition: 0.3s;
            display: block;
        }

        .thumb:hover, .thumb.active { border-color: var(--blue); transform: scale(1.05); background-color: #f0f8ff; }

        /* --- PALETTE --- */
        .palette-card {
            background: white;
            padding: 20px;
            border-radius: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .swatch {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            border: 4px solid white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: 0.2s;
            position: relative;
        }

        .swatch:hover { transform: scale(1.2); }
        .swatch.active { border-color: #333; transform: scale(1.1); }
        .swatch[title="Eraser"]::after { content: '🧽'; position: absolute; top: 10px; left: 10px; font-size: 20px; }

        /* --- CANVAS --- */
        .canvas-container {
            background: white;
            padding: 15px;
            border-radius: 30px;
            border: 8px solid var(--yellow);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            position: relative;
            cursor: crosshair;
        }

        canvas {
            display: block;
            background: url('<?= $current_img ?>') no-repeat center;
            background-size: contain;
            background-color: white;
            border-radius: 15px;
            touch-action: none;
        }

        /* --- BUTTONS --- */
        .controls { margin-top: 20px; display: flex; justify-content: center; gap: 15px; }
        .btn {
            padding: 12px 30px;
            border-radius: 50px;
            border: none;
            font-family: 'Fredoka';
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 5px 0 #bbb;
        }
        .btn:active { transform: translateY(5px); box-shadow: none; }
        .btn-reset { background: #FF595E; color: white; box-shadow: 0 5px 0 #d6454a; }
        .btn-home { background: #eee; color: #555; text-decoration: none; display: inline-block; }
        .btn-save { background: var(--blue); color: white; box-shadow: 0 5px 0 #3a75c9; }

    </style>
</head>
<body>

    <h1>🖍️ Magic Coloring Book 🖍️</h1>

    <div class="main-studio">
        <!-- Sidebar: Change Page -->
        <div class="sidebar">
            <h3 style="color: var(--blue)">Choose a Page</h3>
            <?php foreach($pages as $name => $url): ?>
                <a href="?page=<?= $name ?>" 
                   class="thumb <?= ($selected_page == $name) ? 'active' : '' ?>" 
                   style="background-image: url('<?= $url ?>')"></a>
            <?php endforeach; ?>
        </div>

        <div>
            <!-- Top: Palette -->
            <div class="palette-card">
                <?php foreach($colors as $hex => $name): ?>
                    <div class="swatch" 
                         style="background: <?= $hex ?>" 
                         onclick="changeColor('<?= $hex ?>', '<?= $name ?>', this)" 
                         title="<?= $name ?>"></div>
                <?php endforeach; ?>
            </div>

            <!-- Middle: Canvas -->
            <div class="canvas-container">
                <canvas id="paintCanvas" width="700" height="500"></canvas>
            </div>

            <!-- Bottom: Action Buttons -->
            <div class="controls">
                <button class="btn btn-reset" onclick="resetCanvas()">🔄 Start Over</button>
                <button class="btn btn-save" onclick="saveArt()">💾 Save My Art</button>
                <a href="index.php" class="btn btn-home">🏠 Home</a>
            </div>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('paintCanvas');
        const ctx = canvas.getContext('2d');
        let painting = false;
        let color = '#FF595E';

        /**
         * --- 🔊 IMPROVED FEMALE VOICE LOGIC ---
         */
        function speak(text) {
            window.speechSynthesis.cancel(); // Stop current speech
            const msg = new SpeechSynthesisUtterance(text);
            
            // Get all voices
            const voices = window.speechSynthesis.getVoices();

            // Find the best available female voice
            // 1. Google US English (Female)
            // 2. Microsoft Zira (Windows)
            // 3. Samantha (Mac/iOS)
            const femaleVoice = voices.find(v => 
                v.name.includes('Google US English') || 
                v.name.includes('Zira') || 
                v.name.includes('Samantha') ||
                v.name.includes('Female') ||
                v.name.includes('Victoria')
            );

            if (femaleVoice) {
                msg.voice = femaleVoice;
            }

            msg.pitch = 1.3; // High pitch for a friendly female sound
            msg.rate = 0.9;  // Slightly slow for kids to understand
            window.speechSynthesis.speak(msg);
        }

        // Fix for Chrome/Edge: Voices load asynchronously
        if (window.speechSynthesis.onvoiceschanged !== undefined) {
            window.speechSynthesis.onvoiceschanged = () => window.speechSynthesis.getVoices();
        }

        // --- DRAWING LOGIC ---
        function changeColor(c, name, el) {
            color = c;
            document.querySelectorAll('.swatch').forEach(s => s.classList.remove('active'));
            el.classList.add('active');
            
            if(name === 'Eraser') speak("Magic Eraser picked!");
            else speak(name + " picked! Let's color!");
        }

        function getXY(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return { x: clientX - rect.left, y: clientY - rect.top };
        }

        function start(e) { painting = true; draw(e); }
        function stop() { painting = false; ctx.beginPath(); }

        function draw(e) {
            if(!painting) return;
            const pos = getXY(e);
            ctx.lineWidth = (color === '#FFFFFF') ? 45 : 18;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = color;

            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        }

        function resetCanvas() {
            if(confirm("Clear your masterpiece?")) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                speak("Clean paper! Let's start again.");
            }
        }

        function saveArt() {
            const link = document.createElement('a');
            link.download = 'my-coloring-art.png';
            link.href = canvas.toDataURL();
            link.click();
            speak("Art saved! You are a great artist!");
        }

        // --- LISTENERS ---
        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', draw);
        window.addEventListener('mouseup', stop);

        canvas.addEventListener('touchstart', (e) => { e.preventDefault(); start(e); });
        canvas.addEventListener('touchmove', (e) => { e.preventDefault(); draw(e); });
        canvas.addEventListener('touchend', stop);

        window.onload = () => {
            // Pre-load voices for Chrome
            window.speechSynthesis.getVoices();
            setTimeout(() => {
                speak("Welcome to the coloring book! Pick a color and have fun!");
            }, 500);
            document.querySelector('.swatch').classList.add('active');
        };
    </script>
</body>
</html>