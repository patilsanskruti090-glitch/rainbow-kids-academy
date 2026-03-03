<?php
// --- ABC DATA ARRAY ---
$abc_data = [
    'A' => ['word' => 'Apple', 'emoji' => '🍎'],
    'B' => ['word' => 'Ball', 'emoji' => '⚽'],
    'C' => ['word' => 'Cat', 'emoji' => '🐱'],
    'D' => ['word' => 'Dog', 'emoji' => '🐶'],
    'E' => ['word' => 'Egg', 'emoji' => '🥚'],
    'F' => ['word' => 'Fish', 'emoji' => '🐟'],
    'G' => ['word' => 'Goat', 'emoji' => '🐐'],
    'H' => ['word' => 'Hat', 'emoji' => '👒'],
    'I' => ['word' => 'Igloo', 'emoji' => '🛖'],
    'J' => ['word' => 'Jam', 'emoji' => '🍓'],
    'K' => ['word' => 'Kite', 'emoji' => '🪁'],
    'L' => ['word' => 'Lion', 'emoji' => '🦁'],
    'M' => ['word' => 'Moon', 'emoji' => '🌙'],
    'N' => ['word' => 'Net', 'emoji' => '🕸️'],
    'O' => ['word' => 'Orange', 'emoji' => '🍊'],
    'P' => ['word' => 'Pig', 'emoji' => '🐷'],
    'Q' => ['word' => 'Queen', 'emoji' => '👸'],
    'R' => ['word' => 'Rabbit', 'emoji' => '🐰'],
    'S' => ['word' => 'Sun', 'emoji' => '☀️'],
    'T' => ['word' => 'Tiger', 'emoji' => '🐯'],
    'U' => ['word' => 'Umbrella', 'emoji' => '☂️'],
    'V' => ['word' => 'Van', 'emoji' => '🚐'],
    'W' => ['word' => 'Watch', 'emoji' => '⌚'],
    'X' => ['word' => 'Xylophone', 'emoji' => '🎹'],
    'Y' => ['word' => 'Yo-yo', 'emoji' => '🪀'],
    'Z' => ['word' => 'Zebra', 'emoji' => '🦓'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Printable ABC Practice Sheet | Rainbow Kids</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --pink: #FF85A1;
            --blue: #4D96FF;
            --yellow: #FFD93D;
            --green: #6BCB77;
            --bg: #FFFDF5;
        }

        body {
            font-family: 'Fredoka', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
        }

        /* --- 📝 WORKSHEET CONTAINER --- */
        .worksheet {
            background: white;
            width: 210mm; /* A4 Width */
            min-height: 297mm; /* A4 Height */
            margin: 0 auto;
            padding: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 10px;
            position: relative;
        }

        .header {
            text-align: center;
            border-bottom: 5px dashed var(--blue);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 { color: var(--pink); margin: 0; font-size: 36px; }
        
        .student-info {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-weight: bold;
            color: #555;
        }

        .line-input {
            border-bottom: 2px solid #ccc;
            width: 200px;
            display: inline-block;
        }

        /* --- 🔠 LETTER GRID --- */
        .abc-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .letter-box {
            border: 2px solid #eee;
            border-radius: 15px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .letter-visual {
            font-size: 50px;
            font-weight: bold;
            color: var(--blue);
            width: 60px;
            text-align: center;
        }

        .tracing-area {
            flex-grow: 1;
        }

        /* Dashed lines for tracing */
        .trace-line {
            height: 40px;
            border-bottom: 1px solid #ddd;
            border-top: 1px solid #ddd;
            background-image: linear-gradient(to right, #ccc 50%, rgba(255,255,255,0) 0%);
            background-position: center;
            background-size: 10px 1px;
            background-repeat: repeat-x;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            padding-left: 10px;
            font-size: 28px;
            color: #e0e0e0; /* Very light color for tracing */
            letter-spacing: 20px;
        }

        .word-hint {
            font-size: 14px;
            color: #888;
            text-align: center;
        }

        /* --- 🖨️ PRINT SETTINGS --- */
        @media print {
            body { background: white; padding: 0; }
            .worksheet { box-shadow: none; margin: 0; width: 100%; }
            .no-print { display: none; }
            .letter-box { break-inside: avoid; }
        }

        .no-print-btn {
            display: block;
            margin: 20px auto;
            padding: 15px 30px;
            background: var(--green);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 5px 0 #4da856;
        }

        .no-print-btn:hover { background: #56bd62; }
    </style>
</head>
<body>

    <div class="no-print" style="text-align:center;">
        <button class="no-print-btn" onclick="window.print()">🖨️ Print Worksheet</button>
        <p>Tip: Use <b>"Save as PDF"</b> to keep a digital copy!</p>
        <a href="index.php" style="color: var(--blue); text-decoration: none; font-weight: bold;">⬅ Back to Academy</a>
    </div>

    <!-- 📝 START OF WORKSHEET -->
    <div class="worksheet">
        <div class="header">
            <h1>🌈 My ABC Practice Sheet 🌈</h1>
            <div class="student-info">
                <span>Name: <span class="line-input"></span></span>
                <span>Date: <span class="line-input"></span></span>
            </div>
        </div>

        <div class="abc-grid">
            <?php foreach ($abc_data as $letter => $data): ?>
                <div class="letter-box">
                    <div class="letter-visual">
                        <?php echo $letter; ?><small style="font-size: 20px; vertical-align: middle;"><?php echo strtolower($letter); ?></small>
                    </div>
                    
                    <div class="tracing-area">
                        <div class="trace-line">
                            <?php echo $letter; ?> <?php echo strtolower($letter); ?> <?php echo $letter; ?> <?php echo strtolower($letter); ?>
                        </div>
                        <div class="trace-line"></div> <!-- Empty line for self practice -->
                    </div>

                    <div style="text-align: center;">
                        <span style="font-size: 30px;"><?php echo $data['emoji']; ?></span>
                        <div class="word-hint"><?php echo $data['word']; ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 30px; text-align: center; border-top: 2px solid #eee; padding-top: 10px; color: #aaa; font-size: 12px;">
            Worksheet generated by Rainbow Kids Academy
        </div>
    </div>

</body>
</html>