<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<div class="page-heading">
    <span class="eyebrow">My account</span>
    <h1>Profile settings</h1>
    <p>Manage your personal details and account security.</p>
</div>
<div class="two-col">
<section class="panel">
    <h2>Personal information</h2>
    <p class="muted"><?php echo e($user['email']); ?> · <?php echo e(ucfirst($user['role'])); ?></p><?php form_start('update_profile'); ?>
    <label>Full name<input name="name" required maxlength="100" value="<?php echo e($user['name']); ?>">
    </label><label>Department<input name="department" required maxlength="100" value="<?php echo e($user['department']); ?>">
    </label><?php form_button('Save profile'); ?>
</section>
<section class="panel">
    <h2>Change password</h2><?php form_start('change_password', null, 'validate-password'); ?>
    <label>Current password<input type="password" name="current_password" required autocomplete="current-password"></label>
    <label>New password<input type="password" name="password" required maxlength="72" autocomplete="new-password"></label>
    <label>Confirm new password<input type="password" name="confirm_password" required maxlength="72"></label>
    <p class="hint">At least 8 characters, uppercase, lowercase, number and symbol.</p>
    <p class="form-error" aria-live="polite"></p><?php form_button('Change password'); ?>
</section>
</div>
<?php if ($user['role']!=='admin') {  ?>
<section class="panel">
    <h2>Account deletion request</h2>
    <p>Request administrator review. An approved request deactivates your account while preserving historical records.</p>
    <?php $pending=false; foreach($requests as $request) { if($request['status']==='pending') $pending=true; ?><p><?php echo e($request['created_at']); ?> · <?php status_badge($request['status']); ?></p><?php } ?>
    <?php if(!$pending) { form_start('request_deletion', null, 'confirm-action'); form_button('Request account deletion', 'button button-danger'); } ?>
</section>
<?php } ?>
