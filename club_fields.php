<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<label>Club name
    <input name="name" maxlength="150" value="<?php echo e($record['name'] ?? ''); ?>" required>
</label>
<label>Category
    <select name="category_id" required>
        <option value="">Select category</option><?php foreach ($categories as $category) { ?>
        <option value="<?php echo e($category['id']); ?>" <?php echo ($record['category_id'] ?? 0) == $category['id'] ? 'selected' : ''; ?>><?php echo e($category['name']); ?></option>
        <?php } ?>
    </select>
</label>
<label>Description
    <textarea name="description" maxlength="2000" required><?php echo e($record['description'] ?? ''); ?></textarea>
</label>
<label>Recruitment notice
    <textarea name="recruitment_notice" maxlength="1000" required><?php echo e($record['recruitment_notice'] ?? ''); ?></textarea>
</label>
<label>Illustration
    <select name="image">
        <option value="">No illustration</option><?php foreach ($mapping as $asset) { ?>
        <option value="<?php echo e($asset['web_image']); ?>" <?php echo ($record['image'] ?? '') === $asset['web_image'] ? 'selected' : ''; ?>><?php echo e($asset['club']); ?></option>
        <?php } ?>
    </select>
</label>