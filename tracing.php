<?php 
// --- 1. ALPHABET DATA (Simple range for tracing) ---
$letters = range('A', 'Z');
$alphabet_words = [
    'A' => 'Apple', 'B' => 'Ball', 'C' => 'Cat', 'D' => 'Dog', 'E' => 'Egg',
    'F' => 'Fish', 'G' => 'Goat', 'H' => 'Hat', 'I' => 'Igloo', 'J' => 'Jam',
    'K' => 'Kite', 'L' => 'Lion', 'M' => 'Moon', 'N' => 'Net', 'O' => 'Octopus',
    'P' => 'Pig', 'Q' => 'Queen', 'R' => 'Rabbit', 'S' => 'Sun', 'T' => 'Tiger',
    'U' => 'Umbrella', 'V' => 'Van', 'W' => 'Watch', 'X' => 'Xylophone',
    'Y' => 'Yo-yo', 'Z' => 'Zebra'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Letter Tracing ✍️ | Rainbow Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue: #4D96FF; --pink: #FF85A1; --yellow: #FFD93D; --green: #6BCB77; --bg: #FFFDF5;
        }
        body { font-family: 'Fredoka', sans-serif; background: var(--bg); text-align: center; margin: 0; padding: 20px; color: #333; overflow-x: hidden; }

        .container { max-width: 800px; margin: 0 auto; }

        /* --- TOOLBAR --- */
        .toolbar { 
            background: white; padding: 15px; border-radius: 25px; 
            box-shadow: 0 8px 20px rgba(0,0,0,0.05); margin-bottom: 20px; 
            display: flex; flex-wrap: wrap; justify-content: center; 
            gap: 15px; align-items: center; 
        }

        .letter-select { padding: 10px; border-radius: 15px; border: 2px solid var(--blue); font-family: 'Fredoka'; font-weight: bold; cursor: pointer; font-size: 1rem; }

        .color-palette { display: flex; gap: 8px; }
        .color-btn { width: 35px; height: 35px; border-radius: 50%; border: 3px solid white; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: 0.2s; }
        .color-btn.active { transform: scale(1.2); border-color: #333; }

        /* --- TRACING AREA --- */
        .canvas-area { 
            position: relative; display: inline-block; background: white; 
            border-radius: 30px; border: 10px solid var(--blue); 
            box-shadow: 0 15px 40px rgba(0,0,0,0.1); 
        }
        canvas { display: block; border-radius: 20px; cursor: crosshair; touch-action: none; }

        /* Large Centered Dashed Font Guide */
        .letter-guide {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            font-size: 400px; color: #f2f2f2; z-index: 0; pointer-events: none;
            font-family: 'Courier New', Courier, monospace; font-weight: bold;
            user-select: none;
        }

        .word-display { font-size: 2rem; color: var(--pink); margin: 10px 0; font-weight: bold; }

        .btn-action { padding: 10px 25px; border-radius: 50px; border: none; font-weight: bold; cursor: pointer; transition: 0.2s; font-size: 1rem; }
        .btn-clear { background: var(--pink); color: white; box-shadow: 0 4px 0 #d66e86; }
        .btn-clear:active { transform: translateY(4px); box-shadow: none; }
        .btn-home { background: #eee; color: #555; text-decoration: none; padding: 10px 25px; border-radius: 50px; }

    </style>
</head>
<body>

    <div class="container">
        <h1 style="color: var(--blue); margin-bottom: 5px;">✍️ Alphabet Tracing Fun</h1>
        <p>Pick a letter and trace the dashed lines!</p>

        <div class="toolbar">
            <select class="letter-select" id="letterPicker" onchange="changeLetter()">
                <?php foreach($alphabet_words as $l => $word): ?>
                    <option value="<?= $l ?>" data-word="<?= $word ?>">Letter <?= $l ?></option>
                <?php endforeach; ?>
            </select>

            <div class="color-palette">
                <div class="color-btn active" style="background: #4D96FF" onclick="setColor('#4D96FF', this)"></div>
                <div class="color-btn" style="background: #FF595E" onclick="setColor('#FF595E', this)"></div>
                <div class="color-btn" style="background: #8AC926" onclick="setColor('#8AC926', this)"></div>
                <div class="color-btn" style="background: #FFCA3A" onclick="setColor('#FFCA3A', this)"></div>
                <div class="color-btn" style="background: linear-gradient(to right, red, orange, yellow, green, blue, purple);" title="Rainbow Tool" onclick="setColor('rainbow', this)"></div>
            </div>

            <button class="btn-action btn-clear" onclick="clearCanvas()">🔄 Clear</button>
            <a href="index.php" class="btn-home">🏠 Home</a>
        </div>

        <div class="word-display" id="wordDisplay">A is for Apple</div>

        <div class="canvas-area">
            <!-- Behind the canvas, we show the letter -->
            <div id="guide" class="letter-guide">A</div>
            <canvas id="paint" width="500" height="500"></canvas>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('paint');
        const ctx = canvas.getContext('2d');
        let drawing = false;
        let brushColor = '#4D96FF';
        let isRainbow = false;
        let hue = 0;

        // --- 1. DRAWING LOGIC ---
        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = (e.touches ? e.touches[0].clientX : e.clientX);
            const clientY = (e.touches ? e.touches[0].clientY : e.clientY);
            return { x: clientX - rect.left, y: clientY - rect.top };
        }

        const start = (e) => { drawing = true; draw(e); };
        const end = () => { drawing = false; ctx.beginPath(); };

        const draw = (e) => {
            if (!drawing) return;
            const pos = getPos(e);
            
            ctx.lineWidth = 18;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            
            if(isRainbow) {
                ctx.strokeStyle = `hsl(${hue}, 100%, 50%)`;
                hue = (hue + 5) % 360;
            } else {
                ctx.strokeStyle = brushColor;
            }

            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        };

        // Desktop
        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', draw);
        window.addEventListener('mouseup', end);

        // Mobile/Tablet
        canvas.addEventListener('touchstart', (e) => { e.preventDefault(); start(e); });
        canvas.addEventListener('touchmove', (e) => { e.preventDefault(); draw(e); });
        canvas.addEventListener('touchend', end);

        // --- 2. CONTROLS ---
        function clearCanvas() { ctx.clearRect(0, 0, canvas.width, canvas.height); }

        function setColor(color, el) {
            isRainbow = (color === 'rainbow');
            brushColor = color;
            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
            el.classList.add('active');
        }

        function changeLetter() {
            const picker = document.getElementById('letterPicker');
            const letter = picker.value;
            const word = picker.options[picker.selectedIndex].getAttribute('data-word');

            document.getElementById('guide').innerText = letter;
            document.getElementById('wordDisplay').innerText = `${letter} is for ${word}`;
            
            clearCanvas();
            speak(`${letter}... ${letter} is for ${word}`);
        }

        // --- 3. FEMALE TEACHER VOICE ---
        function speak(text) {
            window.speechSynthesis.cancel();
            const msg = new SpeechSynthesisUtterance(text);
            const voices = window.speechSynthesis.getVoices();
            
            // Filter for high quality female voice
            const femaleVoice = voices.find(v => 
                v.name.includes('Google US English') || 
                v.name.includes('Samantha') || 
                v.name.includes('Zira') || 
                v.name.includes('Female')
            ) || voices[0];

            msg.voice = femaleVoice;
            msg.pitch = 1.25; // Friendly feminine pitch
            msg.rate = 0.85; // Slower for kids
            window.speechSynthesis.speak(msg);
        }

        window.onload = () => {
            // Load voices
            window.speechSynthesis.onvoiceschanged = () => {};
            setTimeout(() => speak("Let's trace some letters! Pick one to start."), 500);
        };
    </script>
</body>
</html>