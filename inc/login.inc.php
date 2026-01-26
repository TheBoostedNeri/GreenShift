<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<link rel="stylesheet" href="../css/stylesheet.css">

<div class="auth-container card">
    <h2 class="auth-title">Login</h2>

    <?php if (!empty($_SESSION['login_error'])): ?>
        <div class="auth-error">
            <?= htmlspecialchars($_SESSION['login_error']); ?>
        </div>
        <?php unset($_SESSION['login_error']); ?>
    <?php endif; ?>

    <form action="php/login.php" method="POST" class="auth-form" autocomplete="off" >

        <div class="form-group">
            <label for="role">Select Role</label>
            <select name="role" id="role" required>
                <option value="admin">Admin</option>
                <option value="instructor">Instructor</option>
                <option value="student">Student</option>
            </select>
        </div>

        <div class="form-group">
            <label for="identifier">Email</label>
            <input type="email" name="identifier" id="identifier" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit" class="auth-btn">Login</button>
    </form>
</div>
