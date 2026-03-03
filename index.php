<?php
// --- Dynamic Content Data ---
$site_name = "Rainbow Kids Academy";
$current_year = date("Y");

// Subjects Array - Added high-quality educational images for each world
$subjects = [
    [
        "title" => "English",
        "icon" => "📘",
        "color" => "var(--blue)",
        "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&q=80&w=400",
        "link" => "e.php",
        "items" => ["Alphabet A-Z", "Phonics Fun", "Easy Words", "Rhymes"]
    ],
    [
        "title" => "Math",
        "icon" => "🔢",
        "color" => "var(--pink)",
        "image" => "https://images.unsplash.com/photo-1518133910546-b6c2fb7d79e3?auto=format&fit=crop&q=80&w=400",
        "link" => "d.php",
        "items" => ["Numbers 1-100", "Shapes Explorer", "Basic Addition", "Counting Games"]
    ],
    [
        "title" => "World (GK)",
        "icon" => "🌍",
        "color" => "var(--green)",
        "image" => "https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&q=80&w=400",
        "link" => "c.php",
        "items" => ["Amazing Animals", "Fruits & Veggies", "Colors", "Seasons"]
    ],
    [
        "title" => "Creativity",
        "icon" => "🎨",
        "color" => "var(--yellow)",
        "image" => "https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&q=80&w=400",
        "link" => "b.php",
        "items" => ["Coloring Pages", "DIY Crafts", "Drawing Tips"]
    ]
];

// Games Array
$games = [
    ["name" => "Puzzles", "icon" => "🧩", "link" => "puzzle.php", "color" => "var(--purple)"],
    ["name" => "Memory", "icon" => "🧠", "link" => "memory.php", "color" => "var(--pink)"],
    ["name" => "Tracing", "icon" => "✍️", "link" => "tracing.php", "color" => "var(--blue)"],
    ["name" => "Art Studio", "icon" => "🖍️", "link" => "coloring.php", "color" => "var(--green)"]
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
            margin: 0; padding: 0;
            font-family: 'Fredoka', sans-serif;
            background-color: var(--bg);
            color: #333;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        a { text-decoration: none; color: inherit; }
        ul { list-style: none; padding: 0; }

        header {
            background: rgba(255, 255, 255, 0.95);
            padding: 15px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .logo { font-size: 28px; font-weight: 700; color: var(--pink); display: flex; align-items: center; gap: 10px; }
        .logo span { animation: wiggle 2s infinite; display: inline-block; }

        nav ul { display: flex; gap: 15px; }
        nav a { font-weight: 600; padding: 8px 18px; border-radius: 50px; transition: 0.3s; }
        nav a:hover { background-color: var(--yellow); transform: scale(1.1); }

        /* --- HERO --- */
        .hero {
            display: flex; align-items: center; justify-content: space-around;
            padding: 80px 5%;
            background: linear-gradient(135deg, #E3F2FD 0%, #FFFDF5 100%);
            flex-wrap: wrap;
        }
        .hero h1 { font-size: 52px; color: var(--purple); line-height: 1.1; margin-bottom: 20px; }
        .btn-start { background-color: var(--pink); color: white; font-size: 24px; padding: 18px 45px; border-radius: 100px; border: none; cursor: pointer; box-shadow: 0 8px 0 #D66E86; transition: 0.2s; font-weight: bold; }
        .hero-img { width: 450px; animation: float 4s ease-in-out infinite; }
        .hero-img img { width: 100%; border-radius: 40px; border: 8px solid white; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }

        /* --- 📘 SUBJECT CARDS WITH IMAGES --- */
        .section-container { padding: 80px 0; }
        .section-title { text-align: center; font-size: 42px; color: var(--blue); margin-bottom: 50px; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 30px; }

        .card {
            background: white; border-radius: 35px; overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: 0.4s;
            border-bottom: 10px solid #ddd;
        }
        .card:hover { transform: translateY(-15px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        
        /* New Image Style for the Subject Section */
        .card-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 5px solid #f0f0f0;
        }

        .card-body { padding: 25px; text-align: center; }
        .card h3 { font-size: 26px; margin: 10px 0; color: #333; }
        .card ul { text-align: left; padding-left: 20px; color: #777; font-size: 16px; line-height: 1.8; }
        /* --- 🎮 GAMES & VIDEOS SECTION --- */
    .fun-section { background-color: #E8F5E9; border-radius: 100px 100px 0 0; }
    .game-btn-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; }
    
    .game-box {
        background: white; padding: 20px 30px; border-radius: 25px;
        font-size: 20px; font-weight: bold; transition: 0.3s;
        border: 3px dashed #ccc; display: flex; align-items: center; gap: 10px;
    }
    .game-box:hover { transform: scale(1.1); border-color: var(--purple); background: var(--bg); }


        /* --- 📝 WORKSHEETS --- */
        .worksheet-section { background: #FFF3E0; padding: 80px 0; }
        .worksheet-box {
            background: white; padding: 25px; border-radius: 30px;
            margin-top: 20px; display: flex; align-items: center;
            justify-content: space-between; font-weight: bold;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
 
          /* --- ⭐ FOOTER --- */
    .parent-footer {
        background-color: var(--purple); color: white;
        padding: 80px 20px; border-top-left-radius: 100px; border-top-right-radius: 100px;
    }
    .footer-grid { display: flex; justify-content: space-around; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; }
    .footer-col { margin-bottom: 30px; max-width: 300px; }
    .footer-col h4 { font-size: 24px; color: var(--yellow); margin-bottom: 20px; }

    /* --- ✨ ANIMATIONS --- */
    @keyframes wiggle { 0%, 100% { transform: rotate(-5deg); } 50% { transform: rotate(5deg); } }
    @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }

    @media (max-width: 768px) {
        header { flex-direction: column; text-align: center; }
        nav ul { margin-top: 15px; }
        .hero h1 { font-size: 38px; }
        .hero-img { width: 100%; margin-top: 40px; }
    }


        /* --- OTHER SECTIONS --- */
        .fun-section { background-color: #E8F5E9; border-radius: 100px 100px 0 0; }
        .game-box { background: white; padding: 20px 30px; border-radius: 25px; font-size: 20px; font-weight: bold; transition: 0.3s; border: 3px dashed #ccc; display: flex; align-items: center; gap: 10px; }

        @keyframes wiggle { 0%, 100% { transform: rotate(-5deg); } 50% { transform: rotate(5deg); } }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }

    </style>
</head>
<body>

    <header>
        <div class="logo"><span>🌈</span> <?php echo $site_name; ?></div>
        <nav>
            <ul>
                <li><a href="#" style="color:var(--pink)">Home</a></li>
                <li><a href="#subjects" style="color:var(--blue)">Subjects</a></li>
                <li><a href="#games" style="color:var(--green)">Fun Zone</a></li>
                <li><a href="#parents" style="color:var(--purple)">Parents</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h1>Making Learning <br><span>Fun & Magical!</span></h1>
            <p>Welcome, Little Explorer! Let's start our journey.</p>
            <button class="btn-start" onclick="document.getElementById('subjects').scrollIntoView();">🚀 Let's Go!</button>
        </div>
        <div class="hero-img">
            <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=600&q=80" alt="Kid Reading">
        </div>
    </section>

    <!-- SUBJECTS SECTION (Choose a World) -->
    <section id="subjects" class="section-container container">
        <h2 class="section-title">✨ Choose a World</h2>
        <div class="grid">
            <?php foreach ($subjects as $s): ?>
            <a href="<?php echo $s['link']; ?>" class="card" style="border-bottom-color: <?php echo $s['color']; ?>">
                <!-- ADDED IMAGE HERE -->
                <img src="<?php echo $s['image']; ?>" class="card-img" alt="<?php echo $s['title']; ?>">
                
                <div class="card-body">
                    <span style="font-size: 30px;"><?php echo $s['icon']; ?></span>
                    <h3><?php echo $s['title']; ?></h3>
                    <ul>
                        <?php foreach ($s['items'] as $item): ?>
                            <li><?php echo $item; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- GAMES SECTION -->
 <!-- GAMES & VIDEO SECTION -->
<section id="games" class="section-container fun-section">
    <div class="container" style="text-align: center;">
        <h2 class="section-title" style="color: var(--purple);">🎮 Games & Stories 📺</h2>
        <div class="game-btn-container">
            <?php foreach ($games as $g): ?>
                <a href="<?php echo $g['link']; ?>" class="game-box">
                    <span style="font-size: 30px;"><?php echo $g['icon']; ?></span> 
                    <span style="color: <?php echo $g['color']; ?>"><?php echo $g['name']; ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Video Player Display -->
        <div style="margin-top: 60px; background: white; padding: 25px; border-radius: 50px; display: inline-block; box-shadow: 0 15px 40px rgba(0,0,0,0.1);">
           
            <h3 style="font-size: 24px; color: var(--blue);"><a href="sun.php">📖 Story Time: The Friendly Sun ☀️</a></h3>
        </div>
    </div>
</section>

    <!-- WORKSHEET SECTION -->
    <section class="section-container worksheet-section">
        <div class="container">
            <h2 class="section-title">📥 My Practice Sheets</h2>
            <div class="grid">
                <div class="worksheet-box" style="border-left: 10px solid var(--blue);">
                    <span>📝 ABC Practice</span>
                    <a href="abc.php" class="btn-start" style="padding: 10px 25px; font-size: 16px;">Open</a>
                </div>
                <div class="worksheet-box" style="border-left: 10px solid var(--pink);">
                    <span>🔢 Math Counting</span>
                    <a href="math.php" class="btn-start" style="padding: 10px 25px; font-size: 16px;">Open</a>
                </div>
                <div class="worksheet-box" style="border-left: 10px solid var(--green);">
                    <span>🦁 Animal Coloring</span>
                    <a href="animal-coloring.php" class="btn-start" style="padding: 10px 25px; font-size: 16px;">Open</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
<footer id="parents" class="parent-footer">
    <div class="footer-grid">
        <div class="footer-col">
            <h4>⭐ Parents' Corner</h4>
            <ul>
                <li>📈 Progress Tracker</li>
                <li>💡 Teaching Tips</li>
                <li>📅 Learning Schedule</li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>📞 Contact Us</h4>
            <p>Hello@RainbowKids.com</p>
            <form action="#" style="margin-top: 15px;">
                <input type="text" placeholder="Email Address" style="padding: 12px; border-radius: 25px; border: none; width: 70%; margin-bottom: 10px;">
                <button style="padding: 10px 25px; border-radius: 25px; border: none; background: var(--yellow); font-weight: bold; cursor: pointer;">Join Newsletter</button>
            </form>
        </div>
        <div class="footer-col">
            <h4>About Our Academy</h4>
            <p>We are dedicated to making safe, fun, and accessible education for children everywhere.</p>
        </div>
    </div>
    <div style="text-align: center; margin-top: 60px; opacity: 0.7; font-size: 14px;">
        &copy; <?php echo $current_year; ?> <?php echo $site_name; ?>. Built with 💖 for Kids.
    </div>
</footer>

</body>
</html>






