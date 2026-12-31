<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<div class="auth-layout">
    <?php require __DIR__ . '/html/login_intro.html'; ?>
    <div class="panel auth-form">
        <h2>Log in</h2>
        <?php if (isset($_GET['expired'])) { ?>
            <div class="flash error">Session expired after 30 minutes of inactivity. Log in again.</div>
        <?php } ?>
        <?php if (isset($_GET['inactive'])) { ?>
            <div class="flash error">Your account is inactive.</div>
        <?php } ?>
        <?php if (isset($_GET['relogin'])) { ?>
            <div class="flash error">Your session has changed. Log in again.</div>
        <?php } ?>
        <form method="post" action="index.php?page=action" onsubmit="return validateLogin()">
            <input type="hidden" name="token" value="<?php echo e($_SESSION['token']); ?>">
            <input type="hidden" name="action" value="login">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" required maxlength="150" autocomplete="email">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required maxlength="72" autocomplete="current-password">
            <p id="error" class="form-error" aria-live="polite"></p>
            <button type="submit" class="button button-wide">Log in</button>
        </form>
        <p>New to UniClubs? <a href="index.php?page=register">Register</a></p>
    </div>
</div>
