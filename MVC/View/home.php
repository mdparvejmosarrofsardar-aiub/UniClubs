<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">AIUB · Campus community</span>
        <h1>Find your people.<br><span>Make campus yours.</span></h1>
        <p>Discover university clubs, get involved in activities and build connections beyond the classroom.</p>
        <div class="actions">
            <a class="button" href="index.php?page=clubs">Explore all clubs →</a>
            <a class="button button-outline" href="index.php?page=<?php echo $user?'dashboard':'register'; ?>"><?php echo $user?'My dashboard':'Create an account'; ?></a>
        </div>
        <div class="hero-meta"><strong><?php echo count($clubs); ?></strong> active clubs <span>·</span> Explore, connect and participate</div>
    </div>
    <?php require __DIR__ . '/html/hero_art.html'; ?>
</section>
<div class="section-heading"><div>
    <h2>Featured clubs</h2>
    <p>Find a community that matches your interests.</p>
</div><a href="index.php?page=clubs">All clubs →</a></div>
<div class="club-grid">
<?php foreach (array_slice($clubs, 0, 4) as $club) { require __DIR__ . '/club_card.php'; } ?>
</div>
<div class="section-heading"><div><h2>University policies</h2><p>Guidelines for a respectful and active campus community.</p></div></div>
<?php  if (!$policies) empty_state('No policies published yet.'); foreach($policies as $policy) { ?>
<article class="panel"><h3><?php echo e($policy['title']); ?></h3><p><?php echo nl2br(e($policy['content'])); ?></p></article>
<?php } ?>
