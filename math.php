<?php
// --- CONFIGURATION ---
$icons = ['🦁', '🐯', '🦒', '🐘', '🍎', '🍓', '🍦', '🎈', '⭐', '🦋'];

/**
 * Function to generate a random counting problem
 */
function getProblem($icons) {
    $count = rand(1, 10);
    $icon = $icons[array_rand($icons)];
    return ['count' => $count, 'icon' => $icon];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Math Counting Worksheet | Rainbow Kids</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --m-blue: #3498db;
            --m-pink: #FF85A1;
            --m-green: #6BCB77;
            --bg: #FFFDF5;
        }

        body {
            font-family: 'Fredoka', sans-serif;
            background-color: #e0e0e0;
            margin: 0;
            padding: 20px;
        }

        /* --- 📝 A4 WORKSHEET STYLE --- */
        .worksheet {
            background: white;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border: 10px solid var(--m-blue);
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            border-bottom: 4px dashed var(--m-pink);
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .header h1 { color: var(--m-blue); font-size: 38px; margin: 0; }
        
        .student-info {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 18px;
            color: #555;
        }

        .line { border-bottom: 2px solid #ddd; width: 200px; display: inline-block; }

        /* --- 🧩 PROBLEM SECTIONS --- */
        h2 { color: var(--m-pink); border-left: 10px solid var(--m-pink); padding-left: 10px; margin-top: 40px; }

        .problem-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .problem-card {
            border: 2px solid #eee;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .icon-area {
            font-size: 30px;
            letter-spacing: 5px;
            max-width: 200px;
            line-height: 1.4;
        }

        .answer-box {
            width: 60px;
            height: 60px;
            border: 3px solid var(--m-blue);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* --- 🔢 PATTERN SECTION --- */
        .pattern-row {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            justify-content: center;
        }

        .pattern-num {
            width: 50px;
            height: 50px;
            border: 2px solid #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }

        .pattern-blank {
            border: 2px dashed var(--m-pink);
            background: #fff9fa;
        }

        /* --- 🖨️ PRINT CONTROL --- */
        @media print {
            body { background: white; padding: 0; }
            .worksheet { box-shadow: none; margin: 0; width: 100%; border: none; }
            .no-print { display: none; }
        }

        .btn-panel { text-align: center; margin-bottom: 20px; }
        .btn {
            background: var(--m-green);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            border: none;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin: 5px;
            box-shadow: 0 4px 0 #4da856;
        }
    </style>
</head>
<body>

    <div class="btn-panel no-print">
        <button class="btn" onclick="window.print()">🖨️ Print Sheet</button>
        <button class="btn" style="background: var(--m-blue); box-shadow: 0 4px 0 #2980b9;" onclick="location.reload()">🔄 New Problems</button>
        <br><br>
        <a href="index.php" style="color: var(--m-blue); font-weight: bold;">Back to Home</a>
    </div>

    <div class="worksheet">
        <div class="header">
            <h1>🔢 Math Counting Adventure 🔢</h1>
            <div class="student-info">
                <span>Name: <span class="line"></span></span>
                <span>Score: <span class="line"></span> / 10</span>
            </div>
        </div>

        <!-- SECTION 1 -->
        <h2>Step 1: How many can you see?</h2>
        <div class="problem-grid">
            <?php for($i=1; $i<=6; $i++): 
                $p = getProblem($icons);
            ?>
            <div class="problem-card">
                <div class="icon-area">
                    <?php for($k=0; $k<$p['count']; $k++) echo $p['icon']; ?>
                </div>
                <div class="answer-box"></div>
            </div>
            <?php endfor; ?>
        </div>

        <!-- SECTION 2 -->
        <h2>Step 2: Fill in the missing numbers</h2>
        <?php 
            for($row=0; $row<2; $row++): 
            $start = rand(1, 20);
            $missing = rand(1, 4);
        ?>
        <div class="pattern-row">
            <?php for($step=0; $step<5; $step++): 
                $val = $start + $step;
            ?>
                <div class="pattern-num <?php if($step == $missing) echo 'pattern-blank'; ?>">
                    <?php if($step != $missing) echo $val; ?>
                </div>
            <?php endfor; ?>
        </div>
        <?php endfor; ?>

        <!-- SECTION 3 -->
        <h2>Step 3: Visual Addition</h2>
        <div class="problem-grid">
            <?php for($i=0; $i<2; $i++): 
                $a = rand(1, 5);
                $b = rand(1, 5);
                $icon = $icons[array_rand($icons)];
            ?>
            <div class="problem-card" style="grid-column: span 2; justify-content: space-around;">
                <div class="icon-area">
                    <?php for($k=0; $k<$a; $k++) echo $icon; ?>
                </div>
                <span style="font-size: 30px; font-weight: bold;">+</span>
                <div class="icon-area">
                    <?php for($k=0; $k<$b; $k++) echo $icon; ?>
                </div>
                <span style="font-size: 30px; font-weight: bold;">=</span>
                <div class="answer-box"></div>
            </div>
            <?php endfor; ?>
        </div>

        <div style="margin-top: 50px; text-align: center; font-size: 14px; color: #aaa;">
            Happy Counting! Generated by Rainbow Kids Academy
        </div>
    </div>

</body>
</html>