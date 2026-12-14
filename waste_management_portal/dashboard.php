<?php
require_once "config.php";
require_login();
$flash = get_flash();
$notificationStmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 10");
$notificationStmt->execute([$_SESSION['user']['id']]);
$notifications = $notificationStmt->fetchAll();
$unreadStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND COALESCE(is_read,0)=0");
$unreadStmt->execute([$_SESSION['user']['id']]);
$unreadCount = (int)$unreadStmt->fetchColumn();
if (is_admin()) {
    $stmt = $pdo->query("SELECT c.*,u.name AS citizen_name,u.email FROM complaints c JOIN users u ON u.id=c.user_id ORDER BY c.created_at DESC");
    $reports = $stmt->fetchAll();
    $feedbackStmt = $pdo->query(
        "SELECT f.id, f.rating, f.message, f.created_at, u.name AS citizen_name, u.email
         FROM feedback f
         JOIN users u ON u.id=f.user_id
         ORDER BY f.created_at DESC, f.id DESC"
    );
    $feedbackItems = $feedbackStmt->fetchAll();
    $pageTitle = "Admin dashboard";
} else {
    $stmt = $pdo->prepare("SELECT * FROM complaints WHERE user_id=? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user']['id']]);
    $reports = $stmt->fetchAll();
    $feedbackItems = [];
    $pageTitle = "My reports";
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($pageTitle) ?> | CleanCity</title><link rel="stylesheet" href="assets/style.css?v=8"><script src="assets/loading.js?v=1"></script></head><body>
<?php require __DIR__ . '/includes/loading_screen.php'; ?>
<nav class="navbar"><a class="brand" href="index.php">♻ CleanCity</a><div><a href="index.php">Home</a><?php if(!is_admin()): ?><a href="report.php">New report</a><a href="pickup.php">Request pickup</a><a href="rewards.php">Rewards</a><?php else: ?><a href="#feedback-list">Feedback</a><?php endif; ?><a href="logout.php">Logout</a></div></nav>
<main class="section dashboard"><div class="dashboard-head"><div><span class="eyebrow"><?= is_admin()?'MANAGEMENT':'CITIZEN AREA' ?></span><h1><?= e($pageTitle) ?></h1><p class="muted">Hello, <?= e($_SESSION['user']['name']) ?>.</p></div><?php if(!is_admin()): ?><a class="button" href="pickup.php">+ Request pickup</a><?php endif; ?></div>
<?php if ($flash): ?><div class="<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php elseif(isset($_GET['submitted'])): ?><div class="success">Your report has been submitted successfully.</div><?php endif; ?>
<section class="notifications-panel" aria-labelledby="notifications-heading">
    <div class="notifications-header">
        <div>
            <h2 id="notifications-heading">Notifications</h2>
            <p class="muted"><?= $unreadCount ? e($unreadCount) . ' unread' : 'You’re all caught up.' ?></p>
        </div>
        <?php if ($unreadCount): ?>
            <form method="post" action="mark_notifications_read.php">
                <button class="small-button" type="submit">Mark all as read</button>
            </form>
        <?php endif; ?>
    </div>
    <?php if ($notifications): ?>
        <ul class="notification-list">
            <?php foreach ($notifications as $notification): ?>
                <li class="notification-item <?= $notification['is_read'] ? '' : 'unread' ?>">
                    <span><?= e($notification['message']) ?></span>
                    <?php if ($notification['created_at']): ?>
                        <time datetime="<?= e(date('c', strtotime($notification['created_at']))) ?>"><?= e(date('d M Y, H:i', strtotime($notification['created_at']))) ?></time>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="muted">No notifications yet.</p>
    <?php endif; ?>
</section>
<?php if (is_admin()): ?>
<section class="admin-feedback" id="feedback-list" aria-labelledby="feedback-list-heading">
    <div class="admin-feedback-heading">
        <div>
            <span class="eyebrow">RESIDENT VOICES</span>
            <h2 id="feedback-list-heading">All feedback</h2>
        </div>
        <span class="admin-feedback-count"><?= count($feedbackItems) ?> submissions</span>
    </div>
    <?php if ($feedbackItems): ?>
        <div class="table-wrap">
            <table class="feedback-table">
                <thead>
                    <tr><th>Resident</th><th>Rating</th><th>Feedback</th><th>Submitted</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbackItems as $item): ?>
                        <tr>
                            <td><?= e($item['citizen_name']) ?><small><?= e($item['email']) ?></small></td>
                            <td><strong><?= (int)$item['rating'] ?>/5</strong></td>
                            <td class="feedback-message"><?= nl2br(e($item['message'])) ?></td>
                            <td><?= $item['created_at'] ? e(date('d M Y, H:i', strtotime($item['created_at']))) : 'Date unavailable' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty">No feedback has been submitted yet.</p>
    <?php endif; ?>
</section>
<?php endif; ?>
<div class="table-wrap"><table><thead><tr><th>Report</th><?php if(is_admin()): ?><th>Citizen</th><?php endif; ?><th>Category</th><th>Location</th><th>Date</th><th>Status</th><?php if(is_admin()): ?><th>Update</th><?php endif; ?></tr></thead><tbody>
<?php if(!$reports): ?><tr><td colspan="<?= is_admin()?7:5 ?>" class="empty">No reports yet.</td></tr><?php endif; ?>
<?php foreach($reports as $r): ?><tr><td><strong><?= e($r['title']) ?></strong><small><?= e($r['description']) ?></small></td>
<?php if(is_admin()): ?><td><?= e($r['citizen_name']) ?><small><?= e($r['email']) ?></small></td><?php endif; ?>
<td><?= e($r['category']) ?></td><td><?= e($r['location']) ?></td><td><?= e(date('d M Y',strtotime($r['created_at']))) ?></td>
<td><span class="status <?= strtolower($r['status']) ?>"><?= e($r['status']) ?></span></td>
<?php if(is_admin()): ?><td><form class="inline-form" method="post" action="update_status.php"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><select name="status"><option <?= $r['status']==='Pending'?'selected':'' ?>>Pending</option><option <?= $r['status']==='In Progress'?'selected':'' ?>>In Progress</option><option <?= $r['status']==='Completed'?'selected':'' ?>>Completed</option></select><button class="small-button">Save</button></form></td><?php endif; ?></tr><?php endforeach; ?>
</tbody></table></div></main><footer>CleanCity • Responsible waste management</footer></body></html>