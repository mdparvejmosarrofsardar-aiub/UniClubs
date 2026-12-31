<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<div class="empty">
    <h1><?php echo $page==='forbidden'?'Access denied':'Page not found'; ?></h1>
    <p>Go back to a permitted page.</p>
    <a class="button" href="index.php">Home</a>
</div>