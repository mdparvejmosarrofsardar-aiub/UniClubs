<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<?php if ($page==='dashboard') { ?>
<div class="page-heading">
    <span class="eyebrow">Student dashboard</span>
    <h1>Welcome, <?php echo e($user['name']); ?></h1>
    <p>Keep track of clubs, activities and your campus commitments.</p>
    <a class="button" href="index.php?page=clubs">Explore clubs →</a>
</div>
<div class="stats">
    <?php foreach(array(
        'Memberships'=>count($memberships),
        'Approved'=>count(array_filter($memberships, function($m){return $m['status']==='approved';})),
        'Open duties'=>count(array_filter($duties, function($d){return !$d['completed'] && $d['status']==='approved';})),
        'Upcoming activities'=>count(array_filter($activities, function($a){return $a['status']==='published' && $a['activity_date']>=date('Y-m-d');}))
    ) as $name=>$value) { ?>
    <div class="stat">
        <span><?php echo e($name); ?></span>
        <strong><?php echo e($value); ?></strong>
    </div>
    <?php } ?>
</div>
<div class="two-col">
<section class="panel">
    <h2>My memberships</h2>
    <?php if(!$memberships) empty_state('You have not applied to any clubs.'); foreach($memberships as $m) { ?>
    <div class="list-row">
        <span><?php echo e($m['name']); ?></span>
        <?php status_badge($m['status']); ?>
    </div>
    <?php } ?>
    <a class="text-link" href="index.php?page=memberships">Manage memberships →</a>
</section>
<section class="panel">
    <h2>Upcoming activities</h2>
    <?php
    $upcoming=array_filter($activities, function($a){return $a['status']==='published' && $a['activity_date']>=date('Y-m-d');});
    if(!$upcoming) empty_state('No upcoming activities.');
    foreach($upcoming as $a) { ?>
    <div class="list-row">
        <span><?php echo e($a['title']); ?><small><?php echo e($a['club']); ?></small></span>
        <?php echo e($a['activity_date']); ?>
    </div>
    <?php } ?>
    <a class="text-link" href="index.php?page=activities">View activities →</a>
</section>
<section class="panel">
    <h2>Assigned duties</h2>
    <?php if(!$duties) empty_state('No duties assigned.'); foreach($duties as $d) { ?>
    <div class="list-row">
        <span><?php echo e($d['task']); ?><small><?php echo e($d['due_date']); ?></small></span>
        <?php status_badge($d['completed']?'completed':'pending'); ?>
    </div>
    <?php } ?>
    <a class="text-link" href="index.php?page=duties">View duties →</a>
</section>
<section class="panel">
    <h2>University policies</h2>
    <?php if(!$policies) empty_state('No published policies.'); foreach($policies as $p) { ?>
    <h3><?php echo e($p['title']); ?></h3>
    <p><?php echo nl2br(e($p['content'])); ?></p>
    <?php } ?>
</section>
</div>
<?php } elseif($page==='memberships') { ?>
<div class="page-heading">
    <h1>My memberships</h1>
    <p>Track applications and manage club participation.</p>
    <a href="index.php?page=clubs" class="button">Find a club</a>
</div>
<?php if(!$memberships) empty_state('You have no membership applications.'); foreach($memberships as $m) { ?>
<article class="panel">
    <div class="section-heading compact">
        <h2><?php echo e($m['name']); ?></h2>
        <?php status_badge($m['status']); ?>
    </div>
    <p><?php echo e($m['reason']); ?></p>
    <p class="muted">Interests: <?php echo e($m['interests']); ?> · Updated <?php echo e($m['updated_at']); ?></p>
    <?php
    if($m['status']==='pending') {
        form_start('cancel', $m['id'], 'inline confirm-action');
        form_button('Cancel application', 'button button-outline');
    } elseif($m['status']==='approved') {
        form_start('withdraw', $m['id'], 'inline confirm-action');
        form_button('Request withdrawal', 'button button-outline');
    } elseif(in_array($m['status'], array('rejected', 'cancelled', 'withdrawn'), true)&&$m['active']) { ?>
        <a class="button" href="index.php?page=club&id=<?php echo e($m['club_id']); ?>">Apply again</a>
    <?php } ?>
</article>
<?php } } elseif($page==='duties') { ?>
<div class="page-heading">
    <h1>My duties</h1>
    <p>Manage tasks assigned by club executives.</p>
</div>
<?php if(!$duties) empty_state('No assigned duties.'); foreach($duties as $d) { ?>
<article class="panel">
    <div class="section-heading compact">
        <h2><?php echo e($d['task']); ?></h2>
        <?php status_badge($d['completed']?'completed':'pending'); ?>
    </div>
    <p><?php echo e($d['club']); ?> · Due <?php echo e($d['due_date']); ?></p>
    <?php if(!$d['completed']&&$d['status']==='approved') {
        form_start('complete_duty', $d['id'], 'inline');
        form_button('Mark complete');
    } ?>
</article>
<?php } ?>
<?php } elseif($page==='activities') { ?>
<div class="page-heading">
    <h1>Activities</h1>
    <p>View published activities and share feedback on completed activities of your approved clubs.</p>
</div>
<?php if(!$activities) empty_state('No activities to display.'); foreach($activities as $a) { ?>
<article class="panel">
    <div class="section-heading compact">
        <h2><?php echo e($a['title']); ?></h2>
        <?php status_badge($a['status']); ?>
    </div>
    <span class="tag"><?php echo e($a['club']); ?></span>
    <p><strong><?php echo e($a['activity_date']); ?></strong> · <?php echo e($a['venue']); ?></p>
    <p><?php echo nl2br(e($a['description'])); ?></p>
    <?php if($a['status']==='completed') { ?>
        <p><strong>Completion summary:</strong> <?php echo e($a['summary']); ?></p>
        <?php if($a['feedback_id']) { ?>
            <p class="muted">Feedback submitted.</p>
        <?php } elseif($a['membership_status']==='approved') {
            form_start('feedback', $a['id']);
            require __DIR__ . '/rating.php'; ?>
            <label>Comments<textarea name="comments" required maxlength="1000"></textarea></label>
            <?php form_button('Submit feedback'); ?>
        <?php } ?>
    <?php } ?>
</article>
<?php } ?>
<?php } ?>