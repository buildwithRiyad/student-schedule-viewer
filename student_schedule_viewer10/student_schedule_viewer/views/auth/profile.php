<?php require_once "views/layouts/header.php"; ?>

<style>
/* Profile container */
.profile-form {
    max-width: 600px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

/* Heading */
.profile-form h2 {
    color: #4e73df;
    margin-bottom: 20px;
    font-size: 26px;
    text-align: center;
}

/* Success message */
.profile-form .success {
    background: #1cc88a;
    color: #fff;
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: bold;
}

/* Form labels and inputs */
.profile-form label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
    color: #333;
}

.profile-form input,
.profile-form select {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
    transition: all 0.3s ease;
}

.profile-form input:focus,
.profile-form select:focus {
    border-color: #4e73df;
    outline: none;
    box-shadow: 0 0 5px rgba(78, 115, 223, 0.3);
}

/* Submit button */
.profile-form button {
    width: 100%;
    padding: 12px;
    background: #4e73df;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

.profile-form button:hover {
    background: #2e59d9;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Responsive */
@media (max-width: 500px) {
    .profile-form {
        padding: 20px;
    }
}
</style>

<div class="profile-form">
    <h2>My Profile</h2>

    <?php if(!empty($success)){ ?>
        <div class="success"><?php echo htmlspecialchars($success); ?></div>
    <?php } ?>

    <form method="POST" action="index.php?controller=auth&action=updateProfile">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

        <label>Email (cannot change)</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

        <label>Department</label>
        <input type="text" name="department" value="<?php echo htmlspecialchars($user['department']); ?>">

        <label>Date of Birth</label>
        <input type="date" name="dob" value="<?php echo htmlspecialchars($user['dob']); ?>">

        <label>Gender</label>
        <select name="gender">
            <option value="male" <?php if($user['gender']=='male') echo 'selected'; ?>>Male</option>
            <option value="female" <?php if($user['gender']=='female') echo 'selected'; ?>>Female</option>
            <option value="other" <?php if($user['gender']=='other') echo 'selected'; ?>>Other</option>
        </select>

        <button type="submit">Update Profile</button>
    </form>
</div>

<?php require_once "views/layouts/footer.php"; ?>
