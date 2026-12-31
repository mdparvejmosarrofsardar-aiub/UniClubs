<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<?php if (!$club) {
    empty_state('Club not found or inactive.');} 
    else { ?>
    <a class="back" href="index.php?page=clubs">← Explore all clubs</a>
    <div class="club-detail">
        <div class="detail-cover">
            <?php if ($club['image']) { ?>
                <img src="Assets/Images/<?php echo e($club['image']); ?>" alt="<?php echo e($club['name']); ?>">
            <?php } else { ?>
                <div class="placeholder-art">UC</div>
            <?php } ?>
        </div>
        <div>
            <span class="tag"><?php echo e($club['category']); ?></span>
            <h1><?php echo e($club['name']); ?></h1>
            <p><?php echo nl2br(e($club['description'])); ?></p>
            <h3>Recruitment notice</h3>
            <p><?php echo nl2br(e($club['recruitment_notice'])); ?></p>
        </div>
    </div>
    <section class="panel">
        <h2>Apply for membership</h2>
        <?php if (!$user) { ?>
            <p>Log in or create a student account to submit an application.</p>
            <a class="button" href="index.php?page=login">Log in</a>
        <?php } elseif ($user['role'] !== 'student') { ?>
            <p>Membership applications are available to students only.</p>
        <?php } else { ?>
            <?php form_start('apply', $club['id']); ?>
            <label>Why do you want to join?
                <textarea name="reason" required maxlength="1000" rows="4"></textarea>
            </label>
            <label>Your interests
                <input type="text" name="interests" required maxlength="250">
            </label>
            <?php form_button('Submit application'); ?>
        <?php } ?>
    </section>
<?php } ?>