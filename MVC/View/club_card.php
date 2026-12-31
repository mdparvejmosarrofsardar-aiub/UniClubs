<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<article class="club-card" data-name="<?php echo e($club['name']); ?>" data-category="<?php echo e($club['category']); ?>" data-description="<?php echo e($club['description']); ?>">
    <a class="club-image" href="index.php?page=club&id=<?php echo e($club['id']); ?>">
        <?php if ($club['image']) { ?>
            <img loading="lazy" src="Assets/Images/<?php echo e($club['image']); ?>" alt="<?php echo e($club['name']); ?> illustration">
        <?php } else { ?>
            <div class="placeholder-art">UC</div>
        <?php } ?>
    </a>
    <div class="club-card-body">
        <span class="tag"><?php echo e($club['category']); ?></span>
        <h3><?php echo e($club['name']); ?></h3>
        <p><?php echo e($club['description']); ?></p>
        <div class="card-actions">
            <?php if ($page === 'clubs') { ?>
                <button type="button" class="button button-outline button-small" onclick="getClub(<?php echo (int)$club['id']; ?>)">View club information</button>
            <?php } ?>
            <a class="text-link" href="index.php?page=club&id=<?php echo e($club['id']); ?>">Full profile →</a>
        </div>
    </div>
</article>