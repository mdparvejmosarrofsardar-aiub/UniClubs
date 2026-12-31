<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<?php require __DIR__ . '/html/document_head.html'; ?>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="index.php"><span class="brand-icon">U</span> Uni<span>Clubs</span></a>
        <nav aria-label="Public navigation">
            <a href="index.php">Home</a>
            <a href="index.php?page=clubs">Explore Clubs</a>
            <?php if ($user) { ?>
                <a href="index.php?page=dashboard">Dashboard</a>
                <a href="index.php?page=profile">Profile</a>
                <?php form_start('logout', null, 'inline'); form_button('Log out', 'button button-small button-outline'); ?>
            <?php } else { ?>
                <?php require __DIR__ . '/html/guest_navigation.html'; ?>
            <?php } ?>
        </nav>
    </div>
<?php if ($user) { ?>
<div class="role-bar">
    <div class="container role-nav">
        <span class="role-chip"><?php echo e(ucfirst($user['role'])); ?> · <?php echo e($user['name']); ?></span>
        <?php
        $nav = array(
            'student'=>array('dashboard'=>'Overview', 'memberships'=>'Memberships', 'activities'=>'Activities', 'duties'=>'Duties'),
            'executive'=>array('dashboard'=>'Overview', 'members'=>'Members & duties', 'activities'=>'Activities', 'club_manage'=>'Club profile'),
            'advisor'=>array('dashboard'=>'Overview', 'reviews'=>'Plan & budget reviews', 'evaluations'=>'Evaluations'),
            'admin'=>array('dashboard'=>'Overview', 'admin_clubs'=>'Clubs & categories', 'admin_users'=>'Accounts', 'policies'=>'Policies & statistics')
        );
        foreach ($nav[$user['role']] as $route=>$label) { ?>
            <a class="<?php echo $page===$route?'selected':''; ?>" href="index.php?page=<?php echo e($route); ?>"><?php echo e($label); ?></a>
        <?php } ?>
    </div>
</div>
<?php } ?>
</header>
<main class="container main">
<?php if (isset($_SESSION['flash'])) {
    $message=$_SESSION['flash'];
    unset($_SESSION['flash']); ?>
    <div role="status" class="flash <?php echo e($message['kind']); ?>"><?php echo e($message['message']); ?></div>
<?php } ?>