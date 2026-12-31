<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
?>
<div class="page-heading">
    <span class="eyebrow">Administration</span>
    <h1><?php echo e(array(
        'dashboard'=>'System overview',
        'admin_clubs'=>'Clubs & categories',
        'admin_users'=>'Accounts & assignments',
        'policies'=>'Policies & participation'
    )[$page]); ?></h1>
    <p>Maintain the UniClubs community, access permissions and university policies.</p>
</div>
<?php if($page==='dashboard') { ?>
<div class="stats">
    <?php foreach($counts as $name=>$value) { ?>
    <div class="stat">
        <span><?php echo e(ucfirst($name)); ?></span>
        <strong><?php echo e($value); ?></strong>
    </div>
    <?php } ?>
</div>
<div class="two-col">
<section class="panel">
    <h2>Club administration</h2>
    <p>Maintain clubs, categories, illustrations and active status.</p>
    <a class="button" href="index.php?page=admin_clubs">Manage clubs</a>
</section>
<section class="panel">
    <h2>Accounts</h2>
    <p>Assign roles and clubs, suspend accounts, reset passwords and review deletions.</p>
    <a class="button" href="index.php?page=admin_users">Manage accounts</a>
</section>
<section class="panel">
    <h2>University policies & statistics</h2>
    <p>Publish guidelines and review club participation.</p>
    <a class="button" href="index.php?page=policies">View policies & statistics</a>
</section>
</div>
<?php } elseif($page==='admin_clubs') { ?>
<div class="two-col">
<section class="panel">
    <h2>Add category</h2>
    <?php form_start('add_category'); ?>
    <label>Category name<input name="name" required maxlength="80"></label>
    <?php form_button('Add category'); ?>
    <p class="muted"><?php echo e(implode(' · ', array_column($categories, 'name'))); ?></p>
</section>
<section class="panel">
    <h2>Create club</h2>
    <?php
    form_start('save_club');
    $record=array();
    require __DIR__ . '/club_fields.php';
    form_button('Create club');
    ?>
</section>
</div>
<h2>Club directory</h2>
<?php foreach($clubs as $club) { ?>
<article class="panel">
    <div class="section-heading compact">
        <div>
            <h3><?php echo e($club['name']); ?></h3>
            <span class="muted"><?php echo e($club['category']); ?></span>
        </div>
        <?php status_badge($club['active']?'active':'inactive'); ?>
    </div>
    <?php form_start('toggle_club', $club['id'], 'inline confirm-action'); form_button($club['active']?'Deactivate':'Activate', 'button button-outline button-small'); ?>
    <details>
        <summary>Edit club details</summary>
        <?php
        form_start('save_club', $club['id']);
        $record=$club;
        require __DIR__ . '/club_fields.php';
        form_button('Save club');
        ?>
    </details>
</article>
<?php } ?>
<?php } elseif($page==='admin_users') { ?>
<h2>Deletion requests</h2>
<?php if(!$requests) empty_state('No account deletion requests.'); foreach($requests as $request) { ?>
<article class="panel">
    <div class="section-heading compact">
        <div>
            <h3><?php echo e($request['name']); ?></h3>
            <p><?php echo e($request['email']); ?> · <?php echo e($request['created_at']); ?></p>
        </div>
        <?php status_badge($request['status']); ?>
    </div>
    <?php if($request['status']==='pending') {
        form_start('review_deletion', $request['id'], 'inline confirm-action'); ?>
        <button name="decision" value="approved" class="button button-danger button-small">Approve soft deletion</button>
        <button name="decision" value="rejected" class="button button-outline button-small">Reject</button>
        </form>
    <?php } ?>
</article>
<?php } ?>
<h2>User accounts</h2>
<?php foreach($accounts as $account) { ?>
<article class="panel">
    <div class="section-heading compact">
        <div>
            <h3><?php echo e($account['name']); ?> <span class="tag"><?php echo e(ucfirst($account['role'])); ?></span></h3>
            <p class="muted"><?php echo e($account['email']); ?> · <?php echo e($account['department']); ?> · <?php echo e($account['club_name']??'No assigned club'); ?></p>
        </div>
        <?php status_badge($account['deleted_at']?'deleted':($account['active']?'active':'inactive')); ?>
    </div>
    <?php if(!$account['deleted_at']) { ?>
        <?php if($account['id']!=$user['id']) {
            form_start('toggle_user', $account['id'], 'inline confirm-action');
            form_button($account['active']?'Suspend account':'Reactivate account', 'button button-outline button-small'); ?>
        <details>
            <summary>Assign role & club</summary>
            <?php form_start('assign_role', $account['id']); ?>
            <label>Role
                <select name="role" required>
                    <?php foreach(array('student', 'executive', 'advisor', 'admin') as $role) { ?>
                    <option value="<?php echo e($role); ?>" <?php echo $role===$account['role']?'selected':''; ?>><?php echo e(ucfirst($role)); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>Assigned club (executive/advisor only)
                <select name="club_id">
                    <option value="">None</option>
                    <?php foreach($clubs as $club) { ?>
                    <option value="<?php echo e($club['id']); ?>" <?php echo $account['club_id']==$club['id']?'selected':''; ?>><?php echo e($club['name']); ?></option>
                    <?php } ?>
                </select>
            </label>
            <?php form_button('Save assignment'); ?>
        </details>
        <?php } ?>
        <details>
            <summary>Reset password</summary>
            <?php form_start('reset_password', $account['id'], 'validate-password'); ?>
            <label>New password<input type="password" name="password" required maxlength="72" autocomplete="new-password"></label>
            <p class="hint">Use at least 8 characters, uppercase, lowercase, number and symbol.</p>
            <p class="form-error" aria-live="polite"></p>
            <?php form_button('Reset password'); ?>
        </details>
    <?php } ?>
</article>
<?php } ?>
<?php } elseif($page==='policies') { ?>
<section class="panel">
    <h2>Publish university policy</h2>
    <?php form_start('save_policy'); ?>
    <label>Title<input name="title" required maxlength="150"></label>
    <label>Policy content<textarea name="content" required maxlength="3000" rows="4"></textarea></label>
    <?php form_button('Publish policy'); ?>
</section>
<h2>Published policies</h2>
<?php if(!$policies) empty_state('No policies published.'); foreach($policies as $p) { ?>
<article class="panel">
    <h3><?php echo e($p['title']); ?></h3>
    <p><?php echo nl2br(e($p['content'])); ?></p>
    <?php form_start('remove_policy', $p['id'], 'inline confirm-action'); form_button('Remove policy', 'button button-danger button-small'); ?>
</article>
<?php } ?>
<section class="panel">
    <h2>Club participation statistics</h2>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Club</th>
                    <th>Approved memberships</th>
                    <th>Total activities</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($stats as $row) { ?>
                <tr>
                    <td><?php echo e($row['name']); ?></td>
                    <td><?php echo e($row['members']); ?></td>
                    <td><?php echo e($row['activities']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<?php } ?>