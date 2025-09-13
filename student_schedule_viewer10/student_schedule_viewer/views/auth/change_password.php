<?php require_once "views/layouts/header.php"; ?>

<style>
/* Container */
.change-password-form {
    max-width: 450px;
    margin: 60px auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

/* Heading */
.change-password-form h2 {
    color: #4e73df;
    text-align: center;
    margin-bottom: 25px;
    font-size: 26px;
}

/* Labels */
.change-password-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
}

/* Inputs */
.change-password-form input {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    transition: border 0.3s;
}

.change-password-form input:focus {
    border-color: #4e73df;
    outline: none;
}

/* Button */
.change-password-form button {
    width: 100%;
    padding: 12px;
    background: #4e73df;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

.change-password-form button:hover {
    background: #2e59d9;
    transform: translateY(-2px);
}

/* Error / Success Messages */
.change-password-form .error {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    border: 1px solid #f5c6cb;
}

.change-password-form .success {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    border: 1px solid #c3e6cb;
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
        <input type="password" name="current_password" placeholder="Enter current password" required>

        <label>New Password</label>
        <input type="password" name="new_password" placeholder="Enter new password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm new password" required>

        <button type="submit">Change Password</button>
    </form>
</div>

<?php require_once "views/layouts/footer.php"; ?>
