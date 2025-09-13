<?php require_once "views/layouts/header.php"; ?>

<style>
/* Container */
.auth-container {
    max-width: 400px;
    margin: 80px auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
    text-align: center;
}

/* Heading */
.auth-container h2 {
    color: #4e73df;
    margin-bottom: 20px;
}

/* Error message */
.error {
    color: #e74a3b;
    margin-bottom: 15px;
}

/* Inputs */
.auth-container input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    transition: border-color 0.3s;
}

.auth-container input:focus {
    border-color: #4e73df;
    outline: none;
}

/* Button */
.auth-container button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background: #4e73df;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

.auth-container button:hover {
    background: #2e59d9;
    transform: translateY(-2px);
}

/* Register link */
.auth-container p {
    margin-top: 15px;
    font-size: 14px;
}

.auth-container a {
    color: #4e73df;
    text-decoration: none;
    transition: color 0.3s;
}

.auth-container a:hover {
    color: #2e59d9;
    text-decoration: underline;
}
</style>

<div class="auth-container">
    <h2>Login</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="index.php?controller=auth&action=login">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="index.php?controller=auth&action=registerForm">Register</a></p>
</div>

<script>
// Optional: Enter key triggers login button click
document.querySelectorAll('.auth-container input').forEach(input => {
    input.addEventListener('keypress', function(e) {
        if(e.key === 'Enter'){
            document.querySelector('.auth-container button').click();
        }
    });
});
</script>

<?php require_once "views/layouts/footer.php"; ?>
