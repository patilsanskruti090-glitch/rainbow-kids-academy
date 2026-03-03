<?php
$site_name = "Puzzle World";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> 🧩</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue: #4D96FF; --pink: #FF85A1; --green: #6BCB77;
            --purple: #9D4EDD; --yellow: #FFD93D; --bg: #FFFDF5;
        }

        body { 
            text-align: center; 
            font-family: 'Fredoka', sans-serif; 
            background: var(--bg); 
            margin: 0; padding: 20px;
        }

        /* --- MENU STYLES --- */
        .puzzle-menu {
            margin-bottom: 30px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .menu-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            transition: 0.3s;
            box-shadow: 0 4px 0 #bbb;
        }
        .menu-btn:active { transform: translateY(4px); box-shadow: none; }
        .btn-easy { background: var(--green); color: white; box-shadow: 0 4px 0 #57a661; }
        .btn-hard { background: var(--pink); color: white; box-shadow: 0 4px 0 #d66e86; }
        .btn-emoji { background: var(--blue); color: white; box-shadow: 0 4px 0 #3a73c9; }

        /* --- BOARD STYLES --- */
        .game-container {
            display: inline-block;
            background: white;
            padding: 15px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 5px solid var(--yellow);
        }

        .board { 
            display: grid; 
            gap: 8px; 
            justify-content: center; 
            margin: 0 auto;
        }

        .tile { 
            width: 80px; height: 80px; 
            background: var(--purple); 
            color: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 2rem; 
            border-radius: 12px; 
            cursor: pointer; 
            user-select: none;
            transition: transform 0.2s, background 0.2s;
        }
        .tile:hover { filter: brightness(1.1); }
        .tile.empty { background: #f0f0f0; cursor: default; }
        
        /* Win Animation */
        @keyframes celebrate {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); background: var(--green); }
            100% { transform: scale(1); }
        }
        .won .tile { animation: celebrate 0.5s ease infinite; }

        .status { margin: 20px; font-size: 1.5rem; color: var(--purple); font-weight: bold; }
        .back-link { display: inline-block; margin-top: 30px; text-decoration: none; color: #888; font-weight: bold; }
    </style>
</head>
<body>

    <h1 style="color: var(--pink);">🌈 Magic Slider Puzzles</h1>
    <p>Choose a level and get them in order!</p>

    <div class="puzzle-menu">
        <button class="menu-btn btn-easy" onclick="initGame(3, 'numbers')">🔢 3x3 Easy</button>
        <button class="menu-btn btn-hard" onclick="initGame(4, 'numbers')">🔢 4x4 Pro</button>
        <button class="menu-btn btn-emoji" onclick="initGame(3, 'emojis')">🦁 Animal Slide</button>
    </div>

    <div id="status" class="status">Click a tile to move it!</div>

    <div class="game-container">
        <div class="board" id="board"></div>
    </div>

    <br>
    <a href="index.php" class="back-link">🏠 Back to Rainbow Academy</a>

    <script>
        let tiles = [];
        let size = 3;
        let mode = 'numbers';
        const animalEmojis = ['🦁', '🦊', '🐱', '🐘', '🐧', '🦒', '🦓', '🐰', '🐹', '🐻', '🐨', '🐷', '🐸', '🐙', '🦋'];

        // --- 🔊 FEMALE VOICE ---
        function speak(text) {
            window.speechSynthesis.cancel();
            const msg = new SpeechSynthesisUtterance(text);
            const voices = window.speechSynthesis.getVoices();
            const femaleVoice = voices.find(v => v.name.includes('Samantha') || v.name.includes('Zira') || v.name.includes('Google US English')) || voices[0];
            msg.voice = femaleVoice;
            msg.pitch = 1.2;
            window.speechSynthesis.speak(msg);
        }

        function initGame(newSize, newMode) {
            size = newSize;
            mode = newMode;
            document.getElementById('board').style.gridTemplateColumns = `repeat(${size}, 80px)`;
            document.getElementById('board').parentElement.classList.remove('won');
            document.getElementById('status').innerText = "Can you solve it?";
            
            // Create tiles
            tiles = [];
            let total = size * size;
            for (let i = 1; i < total; i++) {
                if (mode === 'emojis') tiles.push(animalEmojis[i - 1]);
                else tiles.push(i);
            }
            tiles.push(null); // The empty space

            // Shuffle
            shuffleTiles();
            render();
            speak("Ready? Go!");
        }

        function shuffleTiles() {
            // We do 200 random moves to ensure the puzzle is actually solvable
            for (let i = 0; i < 200; i++) {
                const emptyIdx = tiles.indexOf(null);
                const neighbors = getNeighbors(emptyIdx);
                const randomNeighbor = neighbors[Math.floor(Math.random() * neighbors.length)];
                [tiles[emptyIdx], tiles[randomNeighbor]] = [tiles[randomNeighbor], tiles[emptyIdx]];
            }
        }

        function getNeighbors(idx) {
            const neighbors = [];
            const r = Math.floor(idx / size);
            const c = idx % size;

            if (r > 0) neighbors.push(idx - size); // top
            if (r < size - 1) neighbors.push(idx + size); // bottom
            if (c > 0) neighbors.push(idx - 1); // left
            if (c < size - 1) neighbors.push(idx + 1); // right
            return neighbors;
        }

        function render() {
            const b = document.getElementById('board');
            b.innerHTML = '';
            tiles.forEach((t, i) => {
                const d = document.createElement('div');
                d.className = 'tile' + (t === null ? ' empty' : '');
                d.innerText = t || '';
                d.onclick = () => move(i);
                b.appendChild(d);
            });
        }

        function move(i) {
            const emptyIndex = tiles.indexOf(null);
            const adj = getNeighbors(i);
            
            if (adj.includes(emptyIndex)) {
                [tiles[i], tiles[emptyIndex]] = [tiles[emptyIndex], tiles[i]];
                render();
                checkWin();
            }
        }

        function checkWin() {
            let win = true;
            let total = size * size;
            
            // Re-check current logic against original order
            for (let i = 0; i < total - 1; i++) {
                let expected = (mode === 'emojis') ? animalEmojis[i] : (i + 1);
                if (tiles[i] !== expected) {
                    win = false;
                    break;
                }
            }

            if (win) {
                document.getElementById('status').innerText = "🌟 WOW! YOU WON! 🌟";
                document.getElementById('board').parentElement.classList.add('won');
                speak("Wow! You won! You are a puzzle master!");
            }
        }

        // Initialize first game on load
        window.onload = () => {
            initGame(3, 'numbers');
            window.speechSynthesis.getVoices(); // Warm up
        };
    </script>
</body>
</html>