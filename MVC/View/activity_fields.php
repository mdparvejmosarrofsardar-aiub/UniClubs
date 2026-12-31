<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<label>
    Activity title
    <input name="title" required maxlength="150" value="<?php echo e($proposal['title']??''); ?>">
</label>
<div class="form-grid">
    <label>
        Activity date
        <input type="date" name="activity_date" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo e($proposal['activity_date']??''); ?>">
    </label>
    <label>
        Venue
        <input name="venue" required maxlength="150" value="<?php echo e($proposal['venue']??''); ?>">
    </label>
</div>
<label>
    Description
    <textarea name="description" rows="4" required maxlength="2000"><?php echo e($proposal['description']??''); ?></textarea>
</label>
<label>
    Budget (BDT)
    <input type="number" name="budget" required min="0" max="9999999999.99" step="0.01" value="<?php echo e($proposal['budget']??''); ?>">
</label>