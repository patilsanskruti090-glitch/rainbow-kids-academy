<?php
// --- 1. GAME DATA ---
$themes = [
    'animals' => ['🐶', '🐱', '🐭', '🐹', '🐰', '🦊', '🐻', '🐼', '🦁', '🐘', '🦒', '🦓', '🐷', '🐸', '🐙', '🐢', '🦀', '🦋'],
    'fruits'  => ['🍎', '🍌', '🍓', '🍇', '🍉', '🍍', '🍊', '🍒', '🥭', '🍐', '🍑', '🌽', '🥕', '🥦', '🥑', '🥥', '🥝', '🍋'],
    'space'   => ['🚀', '🌍', '🌙', '⭐', '☀️', '🛸', '🛰️', '🪐', '☄️', '🌌', '🔭', '👨‍🚀', '👾', '🔥', '💎', '🌈', '⚡', '🌀'],
    'vehicles'=> ['🚗', '🚑', '🚒', '✈️', '🚀', '⛵', '🚁', '🚜', '🚲', '🚂', '🛳️', '🛵', '🚌', '🚚', '🚤', '🚠', '🛹', '🛰️']
];

// --- 2. GET USER CHOICES ---
$current_theme = isset($_GET['theme']) ? $_GET['theme'] : 'animals';
$current_level = isset($_GET['level']) ? (int)$_GET['level'] : 16; // Default 16 cards (4x4)

// Fallback for invalid theme
if (!array_key_exists($current_theme, $themes)) { $current_theme = 'animals'; }

// Select emojis for the game
$active_emojis = $themes[$current_theme];
// Pick a random subset based on level (level / 2 because we need pairs)
$selected_emojis = array_slice($active_emojis, 0, $current_level / 2);
// Duplicate for pairs
$cards = array_merge($selected_emojis, $selected_emojis);
// Shuffle the cards
shuffle($cards);

// Calculate grid columns
$cols = ($current_level == 8) ? 4 : (($current_level == 16) ? 4 : 6);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory World | Rainbow Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --p: #9D4EDD; --blue: #4D96FF; --pink: #FF85A1; --green: #6BCB77; --bg: #FFFDF5;
        }
        body { font-family: 'Fredoka', sans-serif; background: var(--bg); text-align: center; margin: 0; padding: 20px; color: #333; }
        
        /* --- MENU STYLES --- */
        .menu { margin-bottom: 15px; display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; align-items: center; }
        .menu-label { font-weight: 700; color: var(--p); margin-right: 5px; }
        .menu-btn { padding: 8px 15px; border-radius: 12px; border: 2px solid #ddd; background: white; cursor: pointer; text-decoration: none; color: #555; font-weight: 600; transition: 0.3s; font-size: 0.9rem; }
        .menu-btn:hover { border-color: var(--blue); }
        .menu-btn.active { background: var(--blue); color: white; border-color: var(--blue); box-shadow: 0 4px 0 #3a73c9; transform: translateY(-2px); }

        /* --- GAME BOARD --- */
        .grid { 
            display: grid; 
            grid-template-columns: repeat(<?= $cols ?>, 80px); 
            gap: 12px; 
            justify-content: center; 
            margin: 20px auto; 
        }
        .card { 
            width: 80px; height: 80px; background: var(--p); border-radius: 15px; 
            cursor: pointer; display: flex; align-items: center; justify-content: center; 
            font-size: 2.5rem; color: transparent; transition: 0.4s; 
            border-bottom: 5px solid rgba(0,0,0,0.2);
            user-select: none;
            perspective: 1000px;
        }
        .card.flipped { background: white; color: initial; border: 2px solid var(--p); transform: rotateY(180deg); border-bottom: 2px solid var(--p); }
        .card.matched { background: var(--green); border-color: white; pointer-events: none; transform: scale(0.95); opacity: 0.8; }

        .btn-home { display: inline-block; margin-top: 30px; padding: 12px 30px; background: var(--pink); color: white; border-radius: 50px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 0 #D66E86; transition: 0.2s; }
        .btn-home:active { transform: translateY(4px); box-shadow: none; }
        
        @media (max-width: 500px) {
            .grid { grid-template-columns: repeat(4, 70px); gap: 8px; }
            .card { width: 70px; height: 70px; font-size: 2rem; }
        }
    </style>
</head>
<body>

    <h1 style="color: var(--p); margin-bottom: 10px;">🧠 Memory Match World</h1>
    
    <!-- THEME SELECTION -->
    <div class="menu">
        <span class="menu-label">Themes:</span>
        <?php foreach(array_keys($themes) as $t): ?>
            <a href="?theme=<?= $t ?>&level=<?= $current_level ?>" class="menu-btn <?= ($current_theme == $t) ? 'active' : '' ?>">
                <?= ucfirst($t) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- DIFFICULTY SELECTION -->
    <div class="menu">
        <span class="menu-label">Difficulty:</span>
        <a href="?theme=<?= $current_theme ?>&level=8" class="menu-btn <?= ($current_level == 8) ? 'active' : '' ?>">Easy</a>
        <a href="?theme=<?= $current_theme ?>&level=16" class="menu-btn <?= ($current_level == 16) ? 'active' : '' ?>">Medium</a>
        <a href="?theme=<?= $current_theme ?>&level=36" class="menu-btn <?= ($current_level == 36) ? 'active' : '' ?>">Hard</a>
    </div>

    <div class="grid">
        <?php foreach ($cards as $emoji): ?>
            <div class="card" data-emoji="<?= $emoji ?>" onclick="flip(this)">
                <span><?= $emoji ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <a href="index.php" class="btn-home">🏠 Back to Academy Home</a>

    <script>
        let flipped = [];
        let matchedCount = 0;
        const totalToMatch = <?= $current_level ?>;

        // --- 🔊 ADVANCED FEMALE VOICE LOGIC ---
        function speak(text) {
            // Stop any current talking
            window.speechSynthesis.cancel();

            const msg = new SpeechSynthesisUtterance(text);
            
            // Get all available voices
            const voices = window.speechSynthesis.getVoices();

            /**
             * Filter for the best female voices. 
             * Priority: Google US English (Female), Samantha (Mac), Microsoft Zira (Windows)
             */
            const femaleVoice = voices.find(v => 
                v.name.includes('Google US English') || 
                v.name.includes('Samantha') || 
                v.name.includes('Zira') || 
                v.name.includes('Microsoft Sabina') || 
                v.name.includes('Victoria') ||
                v.name.toLowerCase().includes('female')
            );

            if (femaleVoice) {
                msg.voice = femaleVoice;
            }

            // Tune settings for a "Friendly Teacher" tone
            msg.pitch = 1.25; // Slightly higher pitch for female sound
            msg.rate = 0.9;   // Slightly slower for clarity
            msg.volume = 1;

            window.speechSynthesis.speak(msg);
        }

        // Required for Chrome as voices load asynchronously
        window.speechSynthesis.onvoiceschanged = () => {
            window.speechSynthesis.getVoices();
        };

        function flip(el) {
            // Prevent clicking more than 2, clicking same card, or clicking already matched card
            if (flipped.length < 2 && !el.classList.contains('flipped') && !el.classList.contains('matched')) {
                el.classList.add('flipped');
                flipped.push(el);

                if (flipped.length === 2) {
                    if (flipped[0].dataset.emoji === flipped[1].dataset.emoji) {
                        // --- MATCH FOUND ---
                        flipped.forEach(c => c.classList.add('matched'));
                        matchedCount += 2;
                        
                        speak("Matched! You found it!");
                        flipped = [];
                        
                        if (matchedCount === totalToMatch) {
                            setTimeout(() => {
                                speak("Fantastic! You have a wonderful memory. You won the game!");
                                alert("🌟 Congratulations! You solved the puzzle! 🌟");
                            }, 600);
                        }
                    } else {
                        // --- NO MATCH ---
                        setTimeout(() => {
                            flipped.forEach(c => c.classList.remove('flipped'));
                            flipped = [];
                        }, 800);
                    }
                }
            }
        }

        // Warm up voice engine and welcome player
        window.onload = () => {
            // Small delay to ensure voices are loaded
            setTimeout(() => {
                speak("Welcome! Can you find all the matching pairs?");
            }, 200);
        };
    </script>
</body>
</html>