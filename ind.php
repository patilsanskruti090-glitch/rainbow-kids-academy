<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rainbow Kids Academy 🌈</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --pink: #FF85A1; --blue: #4D96FF; --yellow: #FFD93D; --green: #6BCB77; --purple: #9D4EDD; --bg: #FFFDF5; }
        body { margin: 0; font-family: 'Fredoka', sans-serif; background-color: var(--bg); }
        .view-section { display: none; padding: 20px; }
        .view-section.active { display: block; }
        header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: sticky; top:0; z-index:100;}
        .logo { font-size: 28px; font-weight: 700; color: var(--pink); cursor: pointer; }
        nav ul { display: flex; gap: 20px; list-style: none; }
        nav a { font-weight: 600; padding: 8px 16px; border-radius: 20px; cursor: pointer; text-decoration: none; color: #555; }
        .hero { text-align: center; padding: 100px 20px; background: linear-gradient(180deg, #E3F2FD, var(--bg)); }
        .btn-start { background: var(--pink); color: white; padding: 15px 40px; border-radius: 50px; border: none; cursor: pointer; font-weight: bold; font-size: 1.2rem; box-shadow: 0 5px 0 #D66E86; transition: 0.2s;}
        .btn-start:active { transform: translateY(3px); box-shadow: none; }
        .login-card { max-width: 400px; margin: 50px auto; background: white; padding: 40px; border-radius: 30px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); text-align: center; }
        input { width: 100%; padding: 15px; margin: 10px 0; border: 2px solid #f0f0f0; border-radius: 15px; box-sizing: border-box; font-family: 'Fredoka'; font-size: 1rem; }
        input:focus { border-color: var(--blue); outline: none; }
    </style>
</head>
<body>

    <header>
        <div class="logo" onclick="showPage('home')">🌈 RainbowKids</div>
        <nav>
            <ul>
                <li><a onclick="showPage('home')">Home</a></li>
                <li><a onclick="showPage('login')" id="loginBtn" style="background:var(--pink); color:white">Login</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- HOME PAGE -->
        <section id="home" class="view-section active">
            <div class="hero">
                <h1>Welcome to <span id="userGreeting" style="color:var(--purple)">Explorer</span>'s Academy!</h1>
                <p style="font-size: 1.2rem; color: #666;">Learn math, English, and art in a magical world.</p>
                <button class="btn-start" onclick="showPage('login')">Start Learning 🚀</button>
            </div>
        </section>

        <!-- LOGIN PAGE -->
        <section id="login" class="view-section">
            <div class="login-card">
                <h2 style="color: var(--blue);">Explorer Login</h2>
                <p style="color: #888;">Enter your magic details to enter!</p>
                
                <form id="loginForm">
                    <input type="email" id="email" placeholder="Explorer Email" required>
                    <input type="password" id="password" placeholder="Secret Password" required>
                    <button type="submit" class="btn-start" style="width:100%; margin-top: 10px;">Unlock Magic 🔓</button>
                </form>
                
                <p style="font-size: 0.8rem; margin-top: 20px; color: #ccc;">Hint: kids@fun.com | 123</p>
            </div>
        </section>
    </main>

    <script>
        function showPage(pageId) {
            document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
            document.getElementById(pageId).classList.add('active');
        }

        // --- 🔌 LOGIN PROCESS ---
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email: email, password: password })
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === "success") {
                    alert(data.message);
                    // 1. Update Greeting
                    document.getElementById('userGreeting').innerText = data.name;
                    document.getElementById('loginBtn').innerText = "Logged In ✅";
                    
                    // 2. Redirect to the Main Dashboard Page
                    // Change 'dashboard.php' to whatever your main game page is named
                    window.location.href = "index.php#home"; 
                    
                    // Or simply show the home view
                    showPage('home');
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Server error. Check if Apache and MySQL are running in XAMPP.");
            });
        });
    </script>
</body>
</html>