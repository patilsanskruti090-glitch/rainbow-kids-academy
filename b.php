<?php
// --- 1. DATA ARRAYS ---

$coloring_pages = [
    [
        "title" => "Amazon Jungle",
        // Updated to a high-quality Amazon Rainforest image
        "img" => "https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=400&auto=format&fit=crop",
        "color" => "#FF6B6B"
    ],
    [
        "title" => "Deep Space",
        "img" => "https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?q=80&w=400&auto=format&fit=crop",
        "color" => "#4D96FF"
    ],
    [
        "title" => "Ocean Life",
        "img" => "https://images.unsplash.com/photo-1551244072-5d12893278ab?q=80&w=400&auto=format&fit=crop",
        "color" => "#6BCB77"
    ],
    [
        "title" => "Magic Flowers",
        "img" => "https://images.unsplash.com/photo-1490750967868-88aa4486c946?q=80&w=400&auto=format&fit=crop",
        "color" => "#FFD93D"
    ]
];

$crafts = [
    [
        "title" => "Paper Plate Animals",
        "emoji" => "🦒",
        "tag" => "Easy",
        "desc" => "Turn simple paper plates into a zoo! All you need is paint, glue, and some paper.",
        "color" => "#4ECDC4"
    ],
    [
        "title" => "DIY Rainbow Slime",
        "emoji" => "🌈",
        "tag" => "Medium",
        "desc" => "Learn the science of stretch! A fun, messy project that explores color mixing.",
        "color" => "#FF85A1"
    ]
];

$tips = [
    ["h" => "1. Start with Shapes", "p" => "Every drawing starts with circles, squares, and triangles. Try drawing a cat using only circles!"],
    ["h" => "2. Sketch Lightly", "p" => "Always sketch your outlines lightly with your pencil so they are easy to erase later."],
    ["h" => "3. Color in Layers", "p" => "Start with light colors first, then add darker colors on top to make your art pop!"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creativity Hub | Amazon Adventure</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF6B6B;
            --secondary: #4ECDC4;
            --accent: #FFE66D;
            --bg: #F7FFF7;
            --text: #2F2E41;
        }

        body {
            font-family: 'Fredoka', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0; padding: 0;
            overflow-x: hidden; scroll-behavior: smooth;
        }

        /* --- ✨ ANIMATIONS --- */
        @keyframes rainbowBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- HEADER --- */
        header {
            background: linear-gradient(45deg, #FF6B6B, #FFD93D, #6BCB77, #4D96FF, #9D4EDD);
            background-size: 400% 400%;
            animation: rainbowBG 10s ease infinite;
            color: white; padding: 80px 20px; text-align: center;
            border-bottom-left-radius: 80px; border-bottom-right-radius: 80px;
            position: relative;
        }

        header h1 { font-size: 4rem; margin: 0; text-shadow: 3px 3px rgba(0,0,0,0.1); }
        .back-btn { position: absolute; left: 20px; top: 20px; background: white; border: none; padding: 10px 20px; border-radius: 50px; cursor: pointer; font-weight: bold; color: var(--primary); }

        .container { max-width: 1100px; margin: 0 auto; padding: 40px 20px; }

        h2 { font-size: 2.5rem; color: var(--primary); display: flex; align-items: center; gap: 15px; }

        /* --- COLORING PAGES --- */
        .coloring-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .print-card {
            background: white; border-radius: 30px; padding: 15px; text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); transition: 0.3s;
            cursor: pointer; border-bottom: 8px solid #eee;
        }

        .print-card:hover { transform: translateY(-15px); }
        .print-card img { width: 100%; height: 180px; border-radius: 20px; object-fit: cover; }
        .btn-speak { background: var(--secondary); color: white; border: none; padding: 8px 15px; border-radius: 50px; cursor: pointer; margin-top: 10px; }

        /* --- DIY CRAFTS --- */
        .craft-list { display: flex; flex-direction: column; gap: 30px; }
        .craft-item {
            display: flex; background: white; border-radius: 40px; overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s;
        }
        .craft-item:hover { transform: scale(1.02); }
        .craft-img {
            width: 250px; display: flex; align-items: center;
            justify-content: center; font-size: 6rem; transition: 0.3s;
        }
        .craft-item:hover .craft-img { transform: scale(1.2) rotate(10deg); }
        .craft-content { padding: 35px; flex: 1; }
        .tag { padding: 5px 15px; border-radius: 20px; color: white; font-weight: bold; font-size: 0.8rem; }

        /* --- DRAWING TIPS --- */
        .tips-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;
        }
        .tip-card {
            background: #fff; padding: 30px; border-radius: 30px;
            border: 4px dashed var(--primary); transition: 0.3s; cursor: pointer;
        }
        .tip-card:hover { background: #fffcfc; border-style: solid; }

        @media (max-width: 768px) {
            .craft-item { flex-direction: column; }
            .craft-img { width: 100%; height: 200px; }
        }
    </style>
</head>
<body>

<header>
    <button class="back-btn" onclick="history.back()">⬅ Back</button>
    <h1 class="reveal">🎨 Creativity Corner</h1>
    <p>Grab your pencils, scissors, and your big imagination!</p>
</header>

<div class="container">
    
    <!-- COLORING SECTION -->
    <section id="coloring" style="margin-bottom: 80px;">
        <h2 class="reveal">🖍️ Free Coloring Pages</h2>
        <div class="coloring-grid">
            <?php foreach($coloring_pages as $page): ?>
                <div class="print-card reveal" style="border-color: <?php echo $page['color']; ?>">
                    <img src="<?php echo $page['img']; ?>" alt="<?php echo $page['title']; ?>">
                    <h3><?php echo $page['title']; ?></h3>
                    <button class="btn-speak" onclick="speak('Let\'s color the <?php echo $page['title']; ?> page!')">🔊 Hear Name</button>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- DIY CRAFTS SECTION -->
    <section id="crafts" style="margin-bottom: 80px;">
        <h2 class="reveal">✂️ DIY Fun Crafts</h2>
        <div class="craft-list">
            <?php foreach($crafts as $craft): ?>
                <div class="craft-item reveal">
                    <div class="craft-img" style="background: <?php echo $craft['color']; ?>22;">
                        <?php echo $craft['emoji']; ?>
                    </div>
                    <div class="craft-content">
                        <span class="tag" style="background: <?php echo $craft['color']; ?>"><?php echo $craft['tag']; ?></span>
                        <h3><?php echo $craft['title']; ?></h3>
                        <p><?php echo $craft['desc']; ?></p>
                        <button class="btn-speak" style="background: <?php echo $craft['color']; ?>" 
                                onclick="speak('<?php echo $craft['title']; ?>. <?php echo $craft['desc']; ?>')">
                            🔊 Read Tutorial
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- DRAWING TIPS SECTION -->
    <section id="tips">
        <h2 class="reveal">🖌️ Quick Drawing Tips</h2>
        <div class="tips-grid">
            <?php foreach($tips as $tip): ?>
                <div class="tip-card reveal" onclick="speak('<?php echo $tip['h']; ?>. <?php echo $tip['p']; ?>')">
                    <h3 style="color:var(--primary)"><?php echo $tip['h']; ?></h3>
                    <p><?php echo $tip['p']; ?></p>
                    <small style="color:var(--secondary)">Click card to hear tip 🔊</small>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

</div>

<footer style="text-align: center; padding: 60px; opacity: 0.6;">
    <p>&copy; 2023 Rainbow Kids Creativity | Made with 🎨 and 💖</p>
</footer>

<script>
    // --- 🔊 TEXT TO SPEECH WITH FEMALE VOICE ---
    function speak(text) {
        window.speechSynthesis.cancel();
        
        const msg = new SpeechSynthesisUtterance(text);
        msg.rate = 0.9; 
        msg.pitch = 1.1; 

        // Get all available voices
        const voices = window.speechSynthesis.getVoices();

        // Specific search for female sounding voices
        const femaleVoice = voices.find(voice => 
            voice.name.includes('Female') || 
            voice.name.includes('Google US English') || 
            voice.name.includes('Zira') || 
            voice.name.includes('Samantha') ||
            voice.name.includes('Victoria')
        );

        if (femaleVoice) {
            msg.voice = femaleVoice;
        }

        window.speechSynthesis.speak(msg);
    }

    // Chrome and some browsers need this to load voices
    window.speechSynthesis.onvoiceschanged = () => {
        window.speechSynthesis.getVoices();
    };

    // --- ✨ SCROLL REVEAL ---
    function reveal() {
        const reveals = document.querySelectorAll(".reveal");
        reveals.forEach(el => {
            const windowHeight = window.innerHeight;
            const elementTop = el.getBoundingClientRect().top;
            if (elementTop < windowHeight - 50) {
                el.classList.add("active");
            }
        });
    }

    window.addEventListener("scroll", reveal);
    window.onload = reveal;
</script>

</body>
</html>