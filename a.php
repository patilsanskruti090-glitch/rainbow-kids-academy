<?php
// --- Dynamic Site Data ---
$site_name = "Rainbow Kids Academy";
$current_year = date("Y");

// Subjects Array
$subjects = [
    [
        "title" => "English",
        "icon" => "📘",
        "color" => "var(--blue)",
        "image" => "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=500&q=80",
        "link" => "e.php",
        "bullets" => ["Alphabet A-Z", "Phonics", "Easy Words", "Rhymes"]
    ],
    [
        "title" => "Math",
        "icon" => "🔢",
        "color" => "var(--pink)",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=500&q=80",
        "link" => "d.php",
        "bullets" => ["Numbers 1-100", "Shapes", "Basic Addition", "Counting Games"]
    ],
    [
        "title" => "World (GK)",
        "icon" => "🌍",
        "color" => "var(--green)",
        "image" => "https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=500&q=80",
        "link" => "c.php",
        "bullets" => ["Animals", "Fruits & Veggies", "Colors", "Seasons"]
    ],
    [
        "title" => "Creativity",
        "icon" => "🎨",
        "color" => "var(--yellow)",
        "image" => "https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=500&q=80",
        "link" => "b.php",
        "bullets" => ["Coloring Pages", "DIY Crafts", "Drawing Tips"]
    ]
];

// Games Array
$games = [
    ["name" => "Puzzles", "icon" => "🧩", "link" => "puzzle.php"],
    ["name" => "Memory Game", "icon" => "🧠", "link" => "memory.php"],
    ["name" => "Alphabet Tracing", "icon" => "✍️", "link" => "tracing.php"],
    ["name" => "Coloring Book", "icon" => "🖍️", "link" => "coloring.php"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> 🌈</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --pink: #FF85A1;
            --blue: #4D96FF;
            --yellow: #FFD93D;
            --green: #6BCB77;
            --purple: #9D4EDD;
            --white: #ffffff;
            --bg: #FFFDF5;
        }

        body {
            margin: 0; padding: 0; font-family: 'Fredoka', sans-serif;
            background-color: var(--bg); color: #333; overflow-x: hidden;
        }

        a { text-decoration: none; color: inherit; }
        ul { list-style: none; padding: 0; }

        /* --- HEADER --- */
        header {
            background: var(--white); padding: 15px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 1000;
        }

        .logo { font-size: 28px; font-weight: 700; color: var(--pink); display: flex; align-items: center; gap: 10px; }
        .logo span { animation: wiggle 2s infinite; display: inline-block; }

        nav ul { display: flex; gap: 20px; }
        nav a { font-weight: 600; font-size: 16px; padding: 8px 16px; border-radius: 20px; transition: 0.3s; }
        nav a:hover { background-color: var(--yellow); transform: scale(1.1); }

        /* --- HERO SECTION --- */
        .hero {
            display: flex; align-items: center; justify-content: space-around;
            padding: 60px 5%; background: linear-gradient(180deg, #E3F2FD 0%, #FFFDF5 100%);
            flex-wrap: wrap;
        }
        .hero-text { max-width: 500px; }
        .hero h1 { font-size: 48px; color: var(--purple); line-height: 1.2; margin-bottom: 20px; }
        .hero h1 span { color: var(--blue); }
        .hero p { font-size: 20px; color: #555; margin-bottom: 30px; }
        
        .btn-start {
            background-color: var(--pink); color: white; font-size: 22px;
            padding: 15px 40px; border-radius: 50px; border: none; cursor: pointer;
            box-shadow: 0 6px 0 #D66E86; transition: 0.2s; font-weight: bold;
        }
        .btn-start:active { transform: translateY(6px); box-shadow: none; }

        .hero-img { width: 450px; animation: float 4s ease-in-out infinite; }
        .hero-img img { width: 100%; border-radius: 30px; border: 5px solid var(--white); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        /* --- SUBJECT CARDS --- */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .section-title { text-align: center; font-size: 36px; color: var(--blue); margin: 60px 0 40px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }

        .card {
            background: white; border-radius: 25px; overflow: hidden;
            box-shadow: 0 10px 15px rgba(0,0,0,0.05); transition: 0.3s;
            border-bottom: 8px solid #ddd;
        }
        .card:hover { transform: translateY(-10px); }
        .card-img { width: 100%; height: 150px; object-fit: cover; }
        .card-content { padding: 20px; text-align: center; }
        .card h3 { font-size: 24px; margin: 10px 0; }
        .card ul { text-align: left; color: #666; font-size: 15px; line-height: 1.8; }

        /* --- GAMES SECTION --- */
        .fun-section { background-color: #F0F8FF; padding: 50px 0; margin-top: 60px; }
        .game-btn {
            display: inline-block; background: white; padding: 15px 25px;
            margin: 10px; border-radius: 15px; font-size: 18px; font-weight: bold;
            color: var(--purple); border: 2px dashed var(--purple); cursor: pointer;
            transition: 0.3s;
        }
        .game-btn:hover { background: var(--purple); color: white; }

        /* --- WORKSHEET BOX --- */
        .worksheet-box {
            background: var(--yellow); padding: 20px; border-radius: 20px;
            margin-top: 20px; display: flex; align-items: center;
            justify-content: space-between; font-weight: bold;
        }

        /* --- FOOTER --- */
        .parent-footer {
            background-color: var(--purple); color: white; padding: 50px 20px;
            margin-top: 80px; border-top-left-radius: 50px; border-top-right-radius: 50px;
        }
        .footer-grid { display: flex; justify-content: space-around; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; }
        .footer-col { margin-bottom: 20px; max-width: 300px; }
        .footer-col h4 { font-size: 22px; margin-bottom: 15px; color: var(--yellow); }

        /* --- ANIMATIONS --- */
        @keyframes wiggle { 0%, 100% { transform: rotate(-5deg); } 50% { transform: rotate(5deg); } }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }

        @media (max-width: 768px) {
            header { flex-direction: column; }
            .hero { text-align: center; }
            .hero-img { width: 100%; margin-top: 30px; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo"><span>🌈</span> <?php echo $site_name; ?></div>
        <nav>
            <ul>
                <li><a href="#" style="color:var(--pink)">Home</a></li>
                <li><a href="#subjects" style="color:var(--blue)">Subjects</a></li>
                <li><a href="#games" style="color:var(--green)">Games</a></li>
                <li><a href="#parents" style="color:#555">Parents</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h1>Making Learning <br><span>Fun & Easy!</span></h1>
            <p>Explore thousands of interactive games, videos, and worksheets designed for young minds.</p>
            <button class="btn-start" onclick="window.location.href='#subjects'">🚀 Start Learning</button>
        </div>
        <div class="hero-img">
            <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=600&q=80" alt="Happy Kid Learning">
        </div>
    </section>

    <!-- SUBJECTS SECTION -->
    <section id="subjects" class="container">
        <h2 class="section-title">✨ Choose a Subject</h2>
        <div class="grid">
            <?php foreach ($subjects as $s): ?>
            <a href="<?php echo $s['link']; ?>" class="card" style="border-bottom-color: <?php echo $s['color']; ?>">
                <img src="<?php echo $s['image']; ?>" class="card-img" alt="<?php echo $s['title']; ?>">
                <div class="card-content">
                    <span style="font-size: 40px;"><?php echo $s['icon']; ?></span>
                    <h3><?php echo $s['title']; ?></h3>
                    <ul>
                        <?php foreach ($s['bullets'] as $bullet): ?>
                            <li><?php echo $bullet; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- GAMES SECTION -->
    <section id="games" class="fun-section">
        <div class="container" style="text-align: center;">
            <h2 class="section-title">🎮 Fun Games & Stories 📺</h2>
            <p style="font-size: 18px; margin-bottom: 30px;">Play to learn! Click a button to start.</p>
            
            <div>
                <?php foreach ($games as $g): ?>
                    <a href="<?php echo $g['link']; ?>" class="game-btn">
                        <?php echo $g['icon'] . " " . $g['name']; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Video/Story Placeholder with Image -->
            <div style="margin-top: 40px; background: white; padding: 20px; border-radius: 20px; display: inline-block; max-width: 650px;">
                <img src="https://images.unsplash.com/photo-1590424753858-3c6a16704fd3?auto=format&fit=crop&w=800&q=80" alt="Story Time" style="border-radius: 10px; width: 100%;">
                <h3><a href="sun.php" style="color:var(--blue)">📺 Featured Story: The Friendly Sun</a></h3>
            </div>
        </div>
    </section>

    <!-- WORKSHEETS SECTION -->
    <section class="container" style="margin-top: 60px; margin-bottom: 60px;">
        <h2 class="section-title">📥 Printable Worksheets</h2>
        <div class="grid">
            <div class="worksheet-box">
                <span>📝 <a href="abc.php">ABC Practice Sheet</a></span>
                <button class="game-btn" style="padding: 5px 15px; font-size: 14px;">Print</button>
            </div>
            <div class="worksheet-box" style="background-color: var(--pink); color: white;">
                <span>🔢 <a href="math.php" style="color:white">Math Counting Sheet</a></span>
                <button class="game-btn" style="padding: 5px 15px; font-size: 14px; border: none;">Print</button>
            </div>
            <div class="worksheet-box" style="background-color: var(--blue); color: white;">
                <span>🦁 <a href="animal-coloring.php" style="color:white">Animal Coloring</a></span>
                <button class="game-btn" style="padding: 5px 15px; font-size: 14px; border: none;">Print</button>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="parents" class="parent-footer">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>⭐ Parent's Corner</h4>
                <p>Teaching tips, progress tracking, and educational schedules for your little ones.</p>
            </div>
            <div class="footer-col">
                <h4>📞 Contact Us</h4>
                <p>Hello@RainbowKids.com</p>
                <div style="margin-top: 10px;">
                    <input type="text" placeholder="Your Email" style="padding: 10px; border-radius: 5px; border: none; width: 70%;">
                    <button style="padding: 10px; border-radius: 5px; border: none; background: var(--yellow); cursor: pointer;">Send</button>
                </div>
            </div>
            <div class="footer-col">
                <h4>About Us</h4>
                <p>We are dedicated to making education fun, accessible, and magical for children everywhere!</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 40px; opacity: 0.7;">
            &copy; <?php echo $current_year; ?> <?php echo $site_name; ?> Learning
        </div>
    </footer>

</body>
</html>