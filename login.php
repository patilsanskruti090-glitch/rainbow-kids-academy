<!-- Replace your Login section and Script with this -->
<section id="login" class="view-section">
    <div class="login-card">
        <h2>Explorer Login</h2>
        <p>Use: <b>kids@fun.com</b> | Code: <b>123</b></p>
        <form id="loginForm">
            <input type="email" id="email" placeholder="Explorer Email" required>
            <input type="password" id="password" placeholder="Secret Code" required>
            <!-- REMOVED THE <a> TAG HERE -->
            <button type="submit" class="btn-start" style="width:100%">Unlock Magic 🔓</button>
        </form>
    </div>
</section>

<script>
    function showPage(pageId) {
        document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
        document.getElementById(pageId).classList.add('active');
    }

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Stop page refresh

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
                // 1. Update UI
                document.getElementById('userGreeting').innerText = data.name;
                document.getElementById('loginBtn').innerText = "Logged In";
                
                // 2. Show alert
                alert(data.message);
                
                // 3. Redirect to your main game page
                window.location.href = "index.html"; 
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Connection error. Make sure api.php is in the correct folder.");
        });
    });
</script>