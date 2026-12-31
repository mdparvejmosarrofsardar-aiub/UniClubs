<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<div class="page-heading">
    <span class="eyebrow">Advisor · <?php echo e($user['club_name']??'Unassigned'); ?></span>
    <h1><?php echo e(array(
        'dashboard'=>'Advisor overview',
        'reviews'=>'Plan & budget reviews',
        'evaluations'=>'Completed activity evaluations'
    )[$page]); ?>
    </h1>
    <p>Review and evaluate the activities of your assigned active club.</p>
</div>
<?php
if (!$user['club_id'] || !$user['club_active']) {
    empty_state('Ask an administrator to assign you to an active club.');
} else {
    $pending=array_filter($activities, function($a){return $a['status']==='pending';});
    if($page==='dashboard') { ?>
<div class="stats">
    <?php foreach(array(
        'Pending plans'=>count(array_filter($pending, function($a){return $a['plan_status']==='pending';})),
        'Pending budgets'=>count(array_filter($pending, function($a){return $a['budget_status']==='pending';})),
        'Completed activities'=>count($completed),
        'Evaluations saved'=>count(array_filter($completed, function($a){return $a['rating']!==null;}))
    ) as $name=>$value) { ?>
    <div class="stat">
        <span><?php echo e($name); ?></span>
        <strong><?php echo e($value); ?></strong>
    </div>
    <?php } ?>
</div>
<section class="panel">
    <h2>Proposals awaiting decisions</h2>
    <?php if(!$pending) empty_state('No pending proposals.'); foreach($pending as $a) { ?>
    <div class="list-row">
        <span><?php echo e($a['title']); ?><small>Plan: <?php echo e($a['plan_status']); ?> · Budget: <?php echo e($a['budget_status']); ?></small></span>
        <a href="index.php?page=reviews">Review →</a>
    </div>
    <?php } ?>
</section>
<?php } elseif($page==='reviews') { ?>
<?php if(!$pending) empty_state('No unpublished proposals for your club.'); foreach($pending as $a) { ?>
<article class="panel">
    <h2><?php echo e($a['title']); ?></h2>
    <p><?php echo e($a['activity_date']); ?> · <?php echo e($a['venue']); ?> · BDT <?php echo e(number_format($a['budget'], 2)); ?></p>
    <p><?php echo nl2br(e($a['description'])); ?></p>
    <div class="two-col">
        <?php foreach(array('plan', 'budget') as $type) { ?>
        <div class="review-box">
            <h3><?php echo e(ucfirst($type)); ?> review</h3>
            <?php status_badge($a[$type.'_status']); ?>
            <?php form_start('review_activity', $a['id']); ?>
            <input type="hidden" name="review_type" value="<?php echo e($type); ?>">
            <label>Decision
                <select name="decision" required>
                    <option value="">Select</option>
                    <option value="approved">Approve</option>
                    <option value="rejected">Reject</option>
                </select>
            </label>
            <label>Comments<textarea name="comment" maxlength="1000"><?php echo e($a[$type.'_comment']??''); ?></textarea></label>
            <?php form_button('Save '.ucfirst($type).' decision'); ?>
        </div>
        <?php } ?>
    </div>
</article>
<?php } ?>
<?php } elseif($page==='evaluations') { ?>
<?php if(!$completed) empty_state('No completed activities to evaluate.'); foreach($completed as $a) { ?>
<article class="panel">
    <h2><?php echo e($a['title']); ?></h2>
    <p><?php echo e($a['activity_date']); ?> · <?php echo e($a['venue']); ?></p>
    <p><strong>Completion summary:</strong> <?php echo e($a['summary']); ?></p>
    <?php if($a['rating']!==null) { ?>
        <p>Saved rating: <?php echo e($a['rating']); ?>/5 · <?php echo e($a['recommendations']); ?></p>
    <?php } ?>
    <?php form_start('evaluate', $a['id']); require __DIR__ . '/rating.php'; ?>
    <label>Recommendations<textarea name="recommendations" required maxlength="2000"><?php echo e($a['recommendations']??''); ?></textarea></label>
    <?php form_button('Save evaluation'); ?>
</article>
<?php } } } ?>