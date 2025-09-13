<?php require_once "views/layouts/header.php"; ?>

<style>
/* Container */
.change-password-form {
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
.change-password-form h2 {
    color: #4e73df;
    margin-bottom: 20px;
}

/* Error and success messages */
.error {
    color: #e74a3b;
    margin-bottom: 15px;
    font-weight: bold;
}

.success {
    color: #1cc88a;
    margin-bottom: 15px;
    font-weight: bold;
}

/* Labels */
.change-password-form label {
    display: block;
    text-align: left;
    margin-top: 15px;
    margin-bottom: 5px;
    font-weight: bold;
}

/* Inputs */
.change-password-form input {
    width: 100%;
    padding: 12px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    transition: border-color 0.3s;
}

.change-password-form input:focus {
    border-color: #4e73df;
    outline: none;
}

/* Button */
.change-password-form button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: #4e73df;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.change-password-form button:hover {
    background: #2e59d9;
    transform: translateY(-2px);
}
</style>

<div class="change-password-form">
    <h2>Change Password</h2>

    <?php if(!empty($error)) { ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php } ?>

    <?php if(!empty($success)) { ?>
        <div class="success"><?php echo htmlspecialchars($success); ?></div>
    <?php } ?>

    <form method="POST" action="index.php?controller=auth&action=changePassword">
        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Change Password</button>
    </form>
</div>

<script>
// Optional: submit on Enter key press
document.querySelectorAll('.change-password-form input').forEach(input => {
    input.addEventListener('keypress', function(e) {
        if(e.key === 'Enter'){
            document.querySelector('.change-password-form button').click();
        }
    });
});
</script>

<?php require_once "views/layouts/footer.php"; ?>
