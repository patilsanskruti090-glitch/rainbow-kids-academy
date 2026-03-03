<?php
// --- 1. DATA ARRAYS ---
$animals = [
    ["e" => "🐘", "n" => "Elephant", "f" => "The largest land animal with a long trunk!"],
    ["e" => "🦒", "n" => "Giraffe", "f" => "The tallest animal with a very long neck."],
    ["e" => "🦁", "n" => "Lion", "f" => "The King of the Jungle with a loud roar!"],
    ["e" => "🐒", "n" => "Monkey", "f" => "They love to swing on trees and eat bananas."],
    ["e" => "🦓", "n" => "Zebra", "f" => "They have black and white stripes all over."],
    ["e" => "🐢", "n" => "Turtle", "f" => "They carry their house on their back!"]
];

$foods = [
    ["n" => "Apple", "e" => "🍎", "c" => "#e74c3c"],
    ["n" => "Banana", "e" => "🍌", "c" => "#f1c40f"],
    ["n" => "Broccoli", "e" => "🥦", "c" => "#2ecc71"],
    ["n" => "Carrot", "e" => "🥕", "c" => "#e67e22"],
    ["n" => "Grapes", "e" => "🍇", "c" => "#9b59b6"],
    ["n" => "Corn", "e" => "🌽", "c" => "#f39c12"]
];

$seasons = [
    ["n" => "Spring", "e" => "🌸", "d" => "Flowers bloom and birds sing.", "cls" => "spring"],
    ["n" => "Summer", "e" => "☀️", "d" => "Hot days and yummy ice cream!", "cls" => "summer"],
    ["n" => "Autumn", "e" => "🍂", "d" => "Leaves turn gold and fall down.", "cls" => "autumn"],
    ["n" => "Winter", "e" => "☃️", "d" => "Cold weather and snowy fun.", "cls" => "winter"]
];

$colors = [
    ["n" => "Red", "c" => "#ff0000"], ["n" => "Orange", "c" => "#ffa500"],
    ["n" => "Yellow", "c" => "#ffff00"], ["n" => "Green", "c" => "#008000"],
    ["n" => "Blue", "c" => "#0000ff"], ["n" => "Indigo", "c" => "#4b0082"],
    ["n" => "Violet", "c" => "#ee82ee"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>World Discovery | Kids GK</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nature: #2ecc71; --fruit: #e74c3c; --sky: #3498db;
            --sun: #f1c40f; --dark: #2c3e50; --bg: #f0fdf4;
        }

        body {
            font-family: 'Fredoka', sans-serif;
            background-color: var(--bg);
            margin: 0; padding: 0; color: var(--dark);
            overflow-x: hidden; scroll-behavior: smooth;
        }

        /* --- ✨ ANIMATIONS --- */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes floating { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

        .reveal { opacity: 0; transform: translateY(30px); transition: 0.8s ease-out; }
        .reveal.active { opacity: 1; transform: translateY(0); }

        /* --- HEADER --- */
        header {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1000&auto=format&fit=crop');
            background-size: cover; background-position: center;
            color: white; padding: 100px 20px; text-align: center;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
            animation: fadeInUp 0.8s ease;
        }
        header h1 { font-size: 3.5rem; margin: 0; }
        .back-btn { position: absolute; left: 20px; top: 20px; background: white; border: none; padding: 10px 20px; border-radius: 50px; cursor: pointer; font-weight: bold; color: var(--sky); }

        .container { max-width: 1100px; margin: -50px auto 50px; padding: 0 20px; }

        .section-box {
            background: white; border-radius: 35px; padding: 40px;
            margin-bottom: 40px; box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            border-top: 12px solid var(--nature);
        }
        h2 { font-size: 2.5rem; margin-top: 0; display: flex; align-items: center; gap: 15px; }

        .animal-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 20px; }
        .animal-card {
            background: #fdfdfd; padding: 25px; border-radius: 25px;
            text-align: center; cursor: pointer; transition: 0.3s;
            border: 2px solid #eee;
        }
        .animal-card:hover { transform: scale(1.1) rotate(2deg); border-color: var(--nature); }
        .animal-card span { font-size: 4rem; display: block; animation: floating 3s infinite ease-in-out; }

        .food-flex { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; }
        .food-tag {
            padding: 12px 30px; border-radius: 50px; color: white;
            font-weight: bold; font-size: 1.2rem; cursor: pointer;
            transition: 0.3s; box-shadow: 0 5px 0 rgba(0,0,0,0.1);
        }
        .food-tag:hover { transform: translateY(-5px); box-shadow: 0 8px 0 rgba(0,0,0,0.1); }

        .color-palette { display: flex; height: 120px; border-radius: 25px; overflow: hidden; margin: 25px 0; border: 5px solid white; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .color-block { flex: 1; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .color-block:hover { flex: 2; font-size: 1.5rem; }

        .seasons-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
        .season-box {
            padding: 25px; border-radius: 30px; display: flex;
            align-items: center; gap: 20px; cursor: pointer; transition: 0.3s;
        }
        .season-box:hover { transform: translateX(10px); }
        .spring { background: #e8f5e9; border: 3px solid #81c784; }
        .summer { background: #fffde7; border: 3px solid #fff176; }
        .autumn { background: #fff3e0; border: 3px solid #ffb74d; }
        .winter { background: #e3f2fd; border: 3px solid #64b5f6; }

        .fact-bubble {
            background: var(--dark); color: white; padding: 20px;
            border-radius: 20px; margin-top: 30px; position: relative;
            cursor: pointer; transition: 0.3s;
        }
    </style>
</head>
<body>

<header>
    <button class="back-btn" onclick="history.back()">⬅ Back</button>
    <h1>🌍 Exploring Our World</h1>
    <p>Tap any card to hear the magic discovery!</p>
</header>

<div class="container">
    <section class="section-box reveal">
        <h2>🦁 Amazing Animals</h2>
        <div class="animal-grid">
            <?php foreach($animals as $a): ?>
                <div class="animal-card" onclick="speak('<?php echo $a['n']; ?>. <?php echo $a['f']; ?>')">
                    <span><?php echo $a['e']; ?></span>
                    <h3><?php echo $a['n']; ?></h3>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-box reveal" style="border-top-color: var(--fruit);">
        <h2>🍎 Fruits & Veggies</h2>
        <div class="food-flex">
            <?php foreach($foods as $f): ?>
                <div class="food-tag" style="background: <?php echo $f['c']; ?>;" onclick="speak('<?php echo $f['n']; ?>')">
                    <?php echo $f['e']; ?> <?php echo $f['n']; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-box reveal" style="border-top-color: var(--sun);">
        <h2>🎨 Colorful World</h2>
        <div class="color-palette">
            <?php foreach($colors as $c): ?>
                <div class="color-block" style="background: <?php echo $c['c']; ?>;" onclick="speak('This is <?php echo $c['n']; ?>')">
                    <?php echo $c['n']; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-box reveal" style="border-top-color: var(--sky);">
        <h2>❄️ The Four Seasons</h2>
        <div class="seasons-grid">
            <?php foreach($seasons as $s): ?>
                <div class="season-box <?php echo $s['cls']; ?>" onclick="speak('<?php echo $s['n']; ?>. <?php echo $s['d']; ?>')">
                    <span style="font-size: 3rem;"><?php echo $s['e']; ?></span>
                    <div><strong><?php echo $s['n']; ?></strong><br><?php echo $s['d']; ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<script>
    // --- 🔊 TALKING FEATURE (FEMALE VOICE) ---
    function speak(text) {
        // Stop any current speech
        window.speechSynthesis.cancel();

        const msg = new SpeechSynthesisUtterance(text);
        
        // Get all available voices
        const voices = window.speechSynthesis.getVoices();

        // 1. Try to find a high-quality Google Female voice (Chrome)
        // 2. Try "Samantha" (Mac/iOS)
        // 3. Try "Zira" (Windows)
        // 4. Default to any voice containing "Female"
        const femaleVoice = voices.find(v => v.name.includes('Google US English')) || 
                           voices.find(v => v.name.includes('Samantha')) || 
                           voices.find(v => v.name.includes('Zira')) || 
                           voices.find(v => v.name.toLowerCase().includes('female')) ||
                           voices[0];

        if (femaleVoice) {
            msg.voice = femaleVoice;
        }

        msg.rate = 0.9;  // Slightly slower for kids
        msg.pitch = 1.2; // Higher pitch sounds more like a friendly female teacher
        
        window.speechSynthesis.speak(msg);
    }

    // Required for Chrome to load voices correctly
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