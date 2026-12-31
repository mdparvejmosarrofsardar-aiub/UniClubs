<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<div class="page-heading">
    <h1>Student registration</h1>
    <p>Create your student account to participate in UniClubs.</p>
</div>
<div class="registration-card">
    <h2>Join UniClubs</h2>
    <p class="muted">Complete all fields to create your account.</p>
    <hr>
    <form method="post" action="index.php?page=action" onsubmit="return validateRegister()">
        <input type="hidden" name="token" value="<?php echo e($_SESSION['token']); ?>">
        <input type="hidden" name="action" value="register">
        <fieldset class="registration-fieldset">
        <legend>Student information</legend>
        <div class="registration-grid">
            <div>
                <label for="fullname">Full name</label>
                <input id="fullname" name="name" required maxlength="100" autocomplete="name" placeholder="Your full name">
            </div>
            <div>
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" required maxlength="150" autocomplete="email" placeholder="Enter your email">
            </div>
            <div>
              <label for="department">Department</label>
              <select id="department" name="department" required>
                 <option value="">Select department</option>
                 <option value="CSE">CSE</option>
                 <option value="EEE">EEE</option>
                 <option value="BBA">BBA</option>
                 <option value="English">English</option>
                 <option value="Other">Other</option>
             </select>
            </div>
            <div>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password">
                <p class="hint">At least 8 characters with uppercase, lowercase, number and symbol.</p>
            </div>
            <div>
                <label for="confirmPassword">Confirm password</label>
                <input id="confirmPassword" type="password" name="confirm_password" required maxlength="72" autocomplete="new-password">
            </div>
            </div>
            <p id="error" class="form-error" aria-live="polite"></p>
            <button type="submit" class="button">Create account</button>
            <button type="reset" class="button button-outline">Reset</button>
        </fieldset>
    </form>
    <p class="registration-login">Already registered? <a href="index.php?page=login">Log in.</a></p>
</div>
