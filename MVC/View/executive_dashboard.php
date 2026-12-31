<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<div class="page-heading">
    <span class="eyebrow">Executive · <?php echo e($user['club_name'] ?? 'Unassigned'); ?></span>
    <h1><?php echo e(array(
        'dashboard'=>'Club overview',
        'members'=>'Members & duties',
        'activities'=>'Activity management',
        'club_manage'=>'Manage club profile'
    )[$page]); ?></h1>
    <p>Manage your assigned active club.</p>
</div>
<?php
if (!$user['club_id'] || !$user['club_active']) {
    empty_state('Ask an administrator to assign you to an active club.');
} else {
    if ($page==='dashboard') { ?>
<div class="stats">
    <?php foreach(array(
        'Approved members'=>count(array_filter($members, function($m){return $m['status']==='approved';})),
        'Pending requests'=>count(array_filter($members, function($m){return $m['status']==='pending' || $m['status']==='withdrawal_requested';})),
        'Activity proposals'=>count($activities),
        'Open duties'=>count(array_filter($duties, function($d){return !$d['completed'];}))
    ) as $name=>$value) { ?>
    <div class="stat">
        <span><?php echo e($name); ?></span>
        <strong><?php echo e($value); ?></strong>
    </div>
    <?php } ?>
</div>
<div class="two-col">
<section class="panel">
    <h2>Membership requests</h2>
    <?php foreach($members as $m) { ?>
    <div class="list-row">
        <span><?php echo e($m['name']); ?></span>
        <?php status_badge($m['status']); ?>
    </div>
    <?php } if(!$members) empty_state('No membership requests.'); ?>
    <a href="index.php?page=members">Manage members →</a>
</section>
<section class="panel">
    <h2>Activity review status</h2>
    <?php foreach($activities as $a) { ?>
    <div class="list-row">
        <span><?php echo e($a['title']); ?><small>Plan: <?php echo e($a['plan_status']); ?> · Budget: <?php echo e($a['budget_status']); ?></small></span>
        <?php status_badge($a['status']); ?>
    </div>
    <?php } if(!$activities) empty_state('No activities yet.'); ?>
    <a href="index.php?page=activities">Manage activities →</a>
</section>
</div>
<?php } elseif($page==='members') { ?>
<h2>Membership applications</h2>
<?php if(!$members) empty_state('No applications yet.'); foreach($members as $m) { ?>
<article class="panel">
    <div class="section-heading compact">
        <div>
            <h3><?php echo e($m['name']); ?></h3>
            <p class="muted"><?php echo e($m['email']); ?> · <?php echo e($m['department']); ?></p>
        </div>
        <?php status_badge($m['status']); ?>
    </div>
    <p><?php echo e($m['reason']); ?></p>
    <p>Interests: <?php echo e($m['interests']); ?></p>
    <?php if(in_array($m['status'], array('pending', 'withdrawal_requested'), true)) {
        form_start($m['status']==='pending'?'member_decision':'withdraw_decision', $m['id'], 'inline'); ?>
        <button class="button button-small" name="decision" value="approve">Approve <?php echo $m['status']==='pending'?'application':'withdrawal'; ?></button>
        <button class="button button-danger button-small" name="decision" value="reject">Reject</button>
        </form>
    <?php } ?>
    <?php if($m['status']==='approved' && $m['student_active'] && $m['student_role']==='student') { ?>
    <details>
        <summary>Assign a duty</summary>
        <?php form_start('assign_duty', $m['id']); ?>
        <label>Task<input name="task" required maxlength="250"></label>
        <label>Due date<input type="date" name="due_date" min="<?php echo date('Y-m-d'); ?>" required></label>
        <?php form_button('Assign duty'); ?>
    </details>
    <?php } ?>
</article>
<?php } ?>
<h2>Assigned duties</h2>
<div class="panel">
    <?php if(!$duties) empty_state('No duties assigned.'); foreach($duties as $d) { ?>
    <div class="list-row">
        <span><?php echo e($d['task']); ?><small><?php echo e($d['name']); ?> · due <?php echo e($d['due_date']); ?></small></span>
        <?php status_badge($d['completed']?'completed':'pending'); ?>
    </div>
    <?php } ?>
</div>
<?php } elseif($page==='club_manage') { ?>
<section class="panel">
    <h2><?php echo e($club['name']); ?></h2>
    <?php form_start('edit_club'); ?>
    <label>Club description<textarea name="description" rows="5" required maxlength="2000"><?php echo e($club['description']); ?></textarea></label>
    <label>Recruitment notice<textarea name="recruitment_notice" rows="4" required maxlength="1000"><?php echo e($club['recruitment_notice']); ?></textarea></label>
    <?php form_button('Save club profile'); ?>
    <a href="index.php?page=club&id=<?php echo e($club['id']); ?>">View public profile →</a>
</section>
<?php } elseif($page==='activities') { ?>
<section class="panel">
    <h2>Submit a new activity proposal</h2>
    <?php
    form_start('submit_activity');
    $proposal=array();
    require __DIR__ . '/activity_fields.php';
    form_button('Submit for review');
    ?>
</section>
<h2>Activity proposals & outcomes</h2>
<?php if(!$activities) empty_state('No activities for this club.'); foreach($activities as $a) { ?>
<article class="panel">
    <div class="section-heading compact">
        <h2><?php echo e($a['title']); ?></h2>
        <?php status_badge($a['status']); ?>
    </div>
    <p><?php echo e($a['activity_date']); ?> · <?php echo e($a['venue']); ?> · BDT <?php echo e(number_format($a['budget'], 2)); ?></p>
    <p><?php echo nl2br(e($a['description'])); ?></p>
    <div class="two-col">
        <div class="review-box">
            <strong>Plan</strong> <?php status_badge($a['plan_status']); ?>
            <p><?php echo e($a['plan_comment'] ?? 'No comments yet.'); ?></p>
        </div>
        <div class="review-box">
            <strong>Budget</strong> <?php status_badge($a['budget_status']); ?>
            <p><?php echo e($a['budget_comment'] ?? 'No comments yet.'); ?></p>
        </div>
    </div>
    <?php if($a['status']==='pending') {
        if($a['plan_status']==='approved' && $a['budget_status']==='approved') {
            form_start('publish_activity', $a['id'], 'inline');
            form_button('Publish activity');
        } ?>
    <details>
        <summary>Revise proposal (resets both reviews)</summary>
        <?php
        form_start('revise_activity', $a['id']);
        $proposal=$a;
        require __DIR__ . '/activity_fields.php';
        form_button('Resubmit proposal');
        ?>
    </details>
    <?php } elseif($a['status']==='published') {
        if($a['activity_date']<date('Y-m-d')) {
            form_start('complete_activity', $a['id']); ?>
            <label>Completion summary<textarea name="summary" required maxlength="2000"></textarea></label>
            <?php form_button('Mark completed'); ?>
        <?php } else { ?>
            <p class="muted">Completion is available after the activity date.</p>
        <?php } ?>
    <?php } elseif($a['status']==='completed') { ?>
        <p><strong>Completion summary:</strong> <?php echo e($a['summary']); ?></p>
    <?php } ?>
</article>
<?php } } } ?>