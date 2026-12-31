<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<div class="page-heading">
    <span class="eyebrow">Find your community</span>
    <h1>Explore clubs</h1>
    <p>Discover <?php echo count($clubs); ?> active clubs across AIUB.</p>
</div>
<div class="filter-bar">
    <label>Search clubs<input id="club-search" type="search" placeholder="Search name or description…" oninput="filterClubs()"></label>
    <label>Category
        <select id="club-category" onchange="filterClubs()">
            <option value="">All categories</option>
            <?php foreach($categories as $category) { ?>
            <option value="<?php echo e($category['name']); ?>"><?php echo e($category['name']); ?></option>
            <?php } ?>
        </select>
    </label>
</div>
<p id="club-count" class="muted"><?php echo count($clubs); ?> clubs</p>
<div id="club-info" class="panel ajax-info" hidden aria-live="polite">
    <button type="button" class="close" onclick="closeClubInfo()" aria-label="Close information">×</button>
    <h2 id="ajax-name"></h2>
    <p id="ajax-category"></p>
    <p id="ajax-description"></p>
    <p id="ajax-notice"></p>
    <a id="ajax-link" class="button" href="index.php?page=clubs">Open full profile</a>
</div>
<div class="club-grid" id="club-grid">
    <?php foreach($clubs as $club) { require __DIR__ . '/club_card.php'; } ?>
</div>
<div id="no-clubs" class="empty" hidden>No clubs match your search.</div>