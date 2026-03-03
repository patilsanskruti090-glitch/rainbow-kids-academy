<?php
// --- 1. DATA CONFIGURATION ---
$site_name = "Magic Art Studio";

$palette = [
    '#FF595E' => 'Red', '#FF924C' => 'Orange', '#FFCA3A' => 'Yellow',
    '#8AC926' => 'Green', '#1982C4' => 'Blue', '#6A4C93' => 'Purple',
    '#FF85A1' => 'Pink', '#8B4513' => 'Brown', '#333333' => 'Black',
    '#ffffff' => 'Eraser'
];

$animals = [
    "blank" => ["name" => "Blank Page", "fact" => "Your imagination is the limit!", "img" => ""],
    "lion" => [
        "name" => "Lion",
        "fact" => "Lions are known as the King of the Jungle!",
        "img" => "https://www.clker.com/cliparts/C/9/Z/O/F/X/lion-outline-hi.png"
    ],
    "elephant" => [
        "name" => "Elephant",
        "fact" => "Elephants have long trunks and big ears!",
        "img" => "https://www.clker.com/cliparts/8/0/c/0/11949847752119748658elephant_outline_01.svg.med.png"
    ],
    "turtle" => [
        "name" => "Turtle",
        "fact" => "Turtles carry their houses on their backs!",
        "img" => "https://www.clker.com/cliparts/a/1/d/1/11949848031520108930turtle_outline_01.svg.med.png"
    ],
    "owl" => [
        "name" => "Owl",
        "fact" => "Owls can see very well in the dark at night!",
        "img" => "https://www.clker.com/cliparts/3/8/c/0/11949848201243171350owl_outline_01.svg.med.png"
    ]
];

$selection = isset($_GET['animal']) ? $_GET['animal'] : 'blank';
$current = isset($animals[$selection]) ? $animals[$selection] : $animals['blank'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> | Rainbow Kids</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --pink: #FF85A1; --blue: #4D96FF; --yellow: #FFD93D; --green: #6BCB77; --bg: #FFFDF5;
        }

        body {
            font-family: 'Fredoka', sans-serif; background-color: var(--bg);
            margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center;
        }

        .no-print { display: block; width: 100%; max-width: 900px; text-align: center; }

        /* --- TOOLBAR --- */
        .toolbar {
            background: white; padding: 20px; border-radius: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-bottom: 20px;
        }

        .color-palette { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-bottom: 15px; }
        .color-btn {
            width: 40px; height: 40px; border-radius: 50%; border: 3px solid white;
            cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2); transition: 0.2s;
            display: flex; align-items: center; justify-content: center;
        }
        .color-btn.active { border-color: #333; transform: scale(1.1); }

        .controls { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; align-items: center; }
        .btn {
            background: #eee; border: none; padding: 10px 20px; border-radius: 15px;
            cursor: pointer; font-family: 'Fredoka'; font-weight: 600; transition: 0.2s;
        }
        .btn:hover { background: #ddd; }
        .btn-primary { background: var(--pink); color: white; }
        .btn-success { background: var(--green); color: white; }

        /* --- CANVAS --- */
        .canvas-container {
            background: white; border: 8px solid var(--blue); border-radius: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); position: relative;
            cursor: crosshair; touch-action: none; overflow: hidden;
        }
        #artCanvas {
            display: block; background-color: white;
            background-image: url('<?php echo $current['img']; ?>');
            background-size: contain; background-repeat: no-repeat; background-position: center;
        }

        /* --- ANIMAL NAV --- */
        .animal-nav { margin-top: 20px; display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; }
        .nav-link {
            text-decoration: none; padding: 8px 15px; background: white; 
            border: 2px solid var(--blue); border-radius: 20px; color: var(--blue); font-weight: bold;
        }
        .nav-link.active { background: var(--blue); color: white; }

        /* --- PRINTABLE WORKSHEET (Hidden by default) --- */
        .worksheet {
            display: none; background: white; width: 210mm; padding: 30px;
            box-sizing: border-box; text-align: center;
        }
        .ws-img { max-width: 80%; max-height: 600px; filter: grayscale(1) contrast(1.2); margin: 20px 0; }
        .trace-text { font-size: 80px; color: #e0e0e0; letter-spacing: 20px; text-transform: uppercase; border-bottom: 2px dashed #ccc; width: 100%; margin: 20px 0; }

        /* --- PRINT LOGIC --- */
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .worksheet { display: block !important; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <h1 style="color: var(--purple); margin: 0 0 10px 0;">🌈 <?php echo $site_name; ?></h1>
        <p>Color online or print a worksheet to use your crayons!</p>

        <div class="toolbar">
            <div class="color-palette">
                <?php foreach ($palette as $hex => $name): ?>
                    <div class="color-btn" style="background: <?php echo $hex; ?>" onclick="setColor('<?php echo $hex; ?>', this)" title="<?php echo $name; ?>">
                        <?php if($name == 'Eraser') echo '🧽'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="controls">
                <button class="btn" onclick="setMode('draw')">🖌️ Brush</button>
                <button class="btn" onclick="setMode('stamp')">⭐ Stamps</button>
                <button class="btn" onclick="clearCanvas()">🗑️ Clear</button>
                <button class="btn btn-primary" onclick="window.print()">🖨️ Print Worksheet</button>
                <button class="btn btn-success" id="saveBtn">💾 Save Digital Art</button>
            </div>
        </div>

        <div class="canvas-container">
            <canvas id="artCanvas" width="800" height="550"></canvas>
        </div>

        <div class="animal-nav">
            <?php foreach($animals as $key => $data): ?>
                <a href="?animal=<?php echo $key; ?>" class="nav-link <?php echo ($selection == $key) ? 'active' : ''; ?>">
                    <?php echo $data['name']; ?>
                </a>
            <?php endforeach; ?>
            <a href="index.php" class="nav-link" style="border-color:#999; color:#999;">🏠 Home</a>
        </div>

        <div style="margin-top: 20px; background: white; padding: 15px; border-radius: 20px; border-left: 5px solid var(--green);">
            <strong>Fun Fact:</strong> <?php echo $current['fact']; ?>
        </div>
    </div>

    <!-- PRINTABLE WORKSHEET AREA -->
    <div class="worksheet">
        <h1 style="color:var(--green); font-size: 40px; margin:0;">Color the <?php echo $current['name']; ?>!</h1>
        <p style="text-align:left; font-weight:bold;">Name: ________________________ Date: ___________</p>
        
        <?php if($selection != 'blank'): ?>
            <img src="<?php echo $current['img']; ?>" class="ws-img">
            <div class="trace-text"><?php echo $current['name']; ?></div>
            <p style="font-style: italic; color: #666;">💡 Did you know? <?php echo $current['fact']; ?></p>
        <?php else: ?>
            <div style="height: 700px; border: 2px solid #eee; margin: 20px 0;">(Draw your masterpiece here!)</div>
        <?php endif; ?>
    </div>

    <script>
        const canvas = document.getElementById('artCanvas');
        const ctx = canvas.getContext('2d');
        let painting = false;
        let color = '#FF595E';
        let mode = 'draw';
        const stamps = ['⭐', '❤️', '☀️', '🌈', '🦋', '🌸'];
        let stampIdx = 0;

        function setColor(c, el) {
            color = c;
            mode = 'draw';
            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
            el.classList.add('active');
        }

        function setMode(m) { mode = m; }
        function clearCanvas() { if(confirm("Clear your drawing?")) ctx.clearRect(0,0,canvas.width,canvas.height); }

        function getXY(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return { x: clientX - rect.left, y: clientY - rect.top };
        }

        function start(e) {
            if(mode === 'stamp') {
                const pos = getXY(e);
                ctx.font = "60px serif";
                ctx.textAlign = "center";
                ctx.textBaseline = "middle";
                ctx.fillText(stamps[stampIdx], pos.x, pos.y);
                stampIdx = (stampIdx + 1) % stamps.length;
                return;
            }
            painting = true;
            draw(e);
        }

        function draw(e) {
            if(!painting || mode !== 'draw') return;
            const pos = getXY(e);
            ctx.lineWidth = color === '#ffffff' ? 40 : 15;
            ctx.lineCap = 'round';
            ctx.strokeStyle = color;
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        }

        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', draw);
        window.addEventListener('mouseup', () => { painting = false; ctx.beginPath(); });

        canvas.addEventListener('touchstart', (e) => { e.preventDefault(); start(e); });
        canvas.addEventListener('touchmove', (e) => { e.preventDefault(); draw(e); });

        // Save Digital Image
        document.getElementById('saveBtn').onclick = () => {
            const temp = document.createElement('canvas');
            temp.width = canvas.width; temp.height = canvas.height;
            const tCtx = temp.getContext('2d');
            tCtx.fillStyle = "white";
            tCtx.fillRect(0,0,temp.width,temp.height);
            
            const img = new Image();
            img.crossOrigin = "anonymous";
            img.src = '<?php echo $current['img']; ?>';
            img.onload = () => {
                if('<?php echo $selection; ?>' !== 'blank') tCtx.drawImage(img, 0,0,canvas.width,canvas.height);
                tCtx.drawImage(canvas, 0,0);
                const link = document.createElement('a');
                link.download = 'my-art.png';
                link.href = temp.toDataURL();
                link.click();
            };
            if('<?php echo $selection; ?>' === 'blank') img.onload();
        };
    </script>
</body>
</html>