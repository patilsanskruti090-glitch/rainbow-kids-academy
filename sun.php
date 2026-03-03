<?php
// --- MULTIPLE STORIES DATABASE ---
$stories = [
    "sun" => [
        "title" => "The Friendly Sun",
        "icon" => "☀️",
        "theme_color" => "#4D96FF",
        "bg_gradient" => "linear-gradient(to bottom, #87CEEB, #E0F7FA)",
        "lines" => [
            "Once upon a time, there was a happy sun named Sunny.",
            "Every morning, Sunny woke up and stretched his long, golden rays.",
            "He loved to smile at the flowers and watch the birds play.",
            "Whenever a cloud felt lonely, Sunny would give them a warm hug.",
            "Sunny reminds us that every day is a new chance to shine!"
        ]
    ],
    "rain" => [
        "title" => "The Happy Raindrop",
        "icon" => "🌧️",
        "theme_color" => "#6BCB77",
        "bg_gradient" => "linear-gradient(to bottom, #4facfe, #00f2fe)",
        "lines" => [
            "Drip drop! Pitter patter! Meet Robin the Raindrop.",
            "Robin lived in a big, fluffy gray cloud with his friends.",
            "One day, he jumped down to help a thirsty little flower grow.",
            "He washed the dusty leaves and made the world smell fresh.",
            "Robin knew that without rain, we wouldn't have beautiful rainbows!"
        ]
    ],
    "star" => [
        "title" => "The Brave Little Star",
        "icon" => "⭐",
        "theme_color" => "#9D4EDD",
        "bg_gradient" => "linear-gradient(to bottom, #0f2027, #203a43, #2c5364)",
        "lines" => [
            "In the deep blue night sky, there was a tiny star named Twinkle.",
            "Twinkle was small, but she had the brightest heart in the galaxy.",
            "She guided lost sailors and made wishes come true for children.",
            "Even when the moon was hiding, Twinkle kept on glowing.",
            "Twinkle shows us that even the smallest light can make a big difference!"
        ]
    ]
];

// Handle story selection
$selected_key = isset($_GET['story']) ? $_GET['story'] : 'sun';
$current_story = isset($stories[$selected_key]) ? $stories[$selected_key] : $stories['sun'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magic Storybook | Rainbow Kids</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink: #FF85A1; --blue: #4D96FF; --yellow: #FFD93D; 
            --green: #6BCB77; --purple: #9D4EDD; --bg: #FFFDF5;
        }

        body {
            margin: 0; font-family: 'Fredoka', sans-serif;
            background-color: var(--bg); color: #333;
            overflow-x: hidden;
        }

        /* --- 🌈 RAINBOW HEADER --- */
        header {
            background: white; padding: 15px 30px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .logo { font-size: 24px; font-weight: 700; color: var(--pink); text-decoration: none; }
        .back-btn { text-decoration: none; color: var(--blue); font-weight: 600; border: 2px solid var(--blue); padding: 8px 15px; border-radius: 20px; transition: 0.3s; }
        .back-btn:hover { background: var(--blue); color: white; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; display: grid; grid-template-columns: 300px 1fr; gap: 30px; }

        /* --- 📚 STORY MENU --- */
        .story-menu {
            background: white; border-radius: 30px; padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); height: fit-content;
        }
        .story-card {
            display: flex; align-items: center; gap: 15px; padding: 15px;
            border-radius: 20px; text-decoration: none; color: inherit;
            margin-bottom: 15px; border: 2px solid transparent; transition: 0.3s;
            background: #f9f9f9;
        }
        .story-card:hover { transform: scale(1.05); background: white; border-color: var(--pink); }
        .story-card.active { background: var(--pink); color: white; border-color: var(--pink); }
        .story-card span { font-size: 30px; }

        /* --- 📺 THEATER PLAYER --- */
        .theater {
            background: white; border-radius: 40px; padding: 40px;
            border: 10px solid <?php echo $current_story['theme_color']; ?>;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1); text-align: center;
            position: relative; overflow: hidden;
        }
        .theater-bg {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: <?php echo $current_story['bg_gradient']; ?>; opacity: 0.3; z-index: 1;
        }
        .theater-content { position: relative; z-index: 2; }

        .character-anim {
            font-size: 100px; display: inline-block;
            animation: float 3s infinite ease-in-out; margin-bottom: 20px;
        }

        .story-display {
            background: white; border-radius: 25px; padding: 30px;
            margin: 20px 0; border: 4px dashed var(--pink); min-height: 120px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; font-weight: 600; color: #444; line-height: 1.4;
        }

        /* --- 🔘 CONTROLS --- */
        .btn-play {
            background: var(--pink); color: white; border: none;
            padding: 15px 40px; border-radius: 50px; font-size: 22px;
            font-weight: bold; cursor: pointer; box-shadow: 0 6px 0 #D66E86; transition: 0.2s;
        }
        .btn-play:hover { transform: translateY(-3px); box-shadow: 0 9px 0 #D66E86; }
        .btn-play:active { transform: translateY(6px); box-shadow: none; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        @media (max-width: 850px) {
            .container { grid-template-columns: 1fr; }
            .story-menu { order: 2; display: flex; overflow-x: auto; gap: 15px; }
            .story-card { margin: 0; min-width: 200px; }
        }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">🌈 Rainbow Academy</a>
    <a href="index.php" class="back-btn">🏠 Home</a>
</header>

<div class="container">
    <!-- STORY MENU -->
    <div class="story-menu">
        <h3 style="text-align: center; color: var(--purple)">Choose a Story</h3>
        <?php foreach ($stories as $key => $s): ?>
            <a href="?story=<?php echo $key; ?>" class="story-card <?php echo ($selected_key == $key) ? 'active' : ''; ?>">
                <span><?php echo $s['icon']; ?></span>
                <strong><?php echo $s['title']; ?></strong>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- THEATER PLAYER -->
    <div class="theater">
        <div class="theater-bg"></div>
        <div class="theater-content">
            <div class="character-anim"><?php echo $current_story['icon']; ?></div>
            <h2 style="color: <?php echo $current_story['theme_color']; ?>; font-size: 32px; margin: 0;"><?php echo $current_story['title']; ?></h2>
            
            <div class="story-display">
                <div id="text-target">Click "Start Story" to begin the magic! ✨</div>
            </div>

            <div class="controls">
                <button class="btn-play" onclick="startStory()">📖 Start Story</button>
                <button onclick="stopStory()" style="background: #ccc; border: none; padding: 10px 20px; border-radius: 20px; cursor: pointer; margin-top: 10px;">🔇 Stop</button>
            </div>
        </div>
    </div>
</div>

<script>
    const storyLines = <?php echo json_encode($current_story['lines']); ?>;
    let currentLine = 0;
    let femaleVoice = null;

    // --- 🔊 FEMALE VOICE ENGINE ---
    function loadFemaleVoice() {
        const voices = window.speechSynthesis.getVoices();
        // Priority list of high-quality female voices
        femaleVoice = voices.find(v => v.name.includes('Google US English') || 
                                       v.name.includes('Samantha') || 
                                       v.name.includes('Zira') || 
                                       v.name.toLowerCase().includes('female'));
    }

    // Chrome/Edge need this to load voices
    window.speechSynthesis.onvoiceschanged = loadFemaleVoice;

    function speakLine(text, callback) {
        window.speechSynthesis.cancel();
        if (!femaleVoice) loadFemaleVoice();

        const msg = new SpeechSynthesisUtterance(text);
        msg.voice = femaleVoice;
        msg.rate = 0.85; // Slightly slower for kids
        msg.pitch = 1.2; // Slightly higher/friendly pitch
        
        msg.onend = function() {
            if (callback) callback();
        };
        
        window.speechSynthesis.speak(msg);
    }

    function startStory() {
        currentLine = 0;
        playNext();
    }

    function playNext() {
        if (currentLine < storyLines.length) {
            const lineText = storyLines[currentLine];
            document.getElementById('text-target').innerText = lineText;
            
            speakLine(lineText, () => {
                currentLine++;
                setTimeout(playNext, 1200); // 1.2 sec pause between pages
            });
        } else {
            document.getElementById('text-target').innerText = "The End! You are a brilliant reader! 🌟";
            speakLine("The End! You are a brilliant reader!");
        }
    }

    function stopStory() {
        window.speechSynthesis.cancel();
        currentLine = storyLines.length;
        document.getElementById('text-target').innerText = "Paused. Click Start to read again!";
    }

    // Initialize voice list
    loadFemaleVoice();
</script>

</body>
</html>