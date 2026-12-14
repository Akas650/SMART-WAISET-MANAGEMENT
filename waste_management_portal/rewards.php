<?php
require_once "config.php";
$isDemoMode = is_string($_GET['demo'] ?? null) && $_GET['demo'] === '1';

if (!$isDemoMode) {
    require_login();

    if (is_admin()) {
        http_response_code(403);
        exit("Rewards are only available to resident accounts.");
    }
}

$badges = [
    ['threshold' => 10, 'title' => 'First Green Step', 'description' => 'Complete your first waste request.', 'icon' => '🌱'],
    ['threshold' => 50, 'title' => 'Clean City Helper', 'description' => 'Earn 50 eco points for your community.', 'icon' => '♻️'],
    ['threshold' => 100, 'title' => 'Eco Champion', 'description' => 'Reach 100 eco points.', 'icon' => '🌿'],
    ['threshold' => 250, 'title' => 'Green Guardian', 'description' => 'Reach 250 eco points.', 'icon' => '🏆'],
];

if ($isDemoMode) {
    $userName = 'Demo resident';
    $totalPoints = 70;
    $completedRequests = 7;
    $rewardHistory = [
        ['title' => 'Pickup request — Household waste', 'category' => 'Household', 'points' => 10, 'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['title' => 'Report plastic waste near the park', 'category' => 'Plastic', 'points' => 10, 'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))],
        ['title' => 'Pickup request — Recyclables', 'category' => 'Plastic', 'points' => 10, 'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))],
    ];
} else {
    $userName = $_SESSION['user']['name'];
    $userId = (int)$_SESSION['user']['id'];
    $summaryStmt = $pdo->prepare(
        "SELECT COALESCE(SUM(points), 0) AS total_points, COUNT(*) AS completed_requests
         FROM reward_points
         WHERE user_id = ?"
    );
    $summaryStmt->execute([$userId]);
    $summary = $summaryStmt->fetch();
    $totalPoints = (int)$summary['total_points'];
    $completedRequests = (int)$summary['completed_requests'];

    $historyStmt = $pdo->prepare(
        "SELECT rp.points, rp.created_at, c.title, c.category
         FROM reward_points rp
         JOIN complaints c ON c.id = rp.complaint_id
         WHERE rp.user_id = ?
         ORDER BY rp.created_at DESC, rp.id DESC
         LIMIT 10"
    );
    $historyStmt->execute([$userId]);
    $rewardHistory = $historyStmt->fetchAll();
}

$unlockedBadges = 0;
$previousThreshold = 0;
$nextBadge = null;
foreach ($badges as $badge) {
    if ($totalPoints >= $badge['threshold']) {
        $unlockedBadges++;
        $previousThreshold = $badge['threshold'];
    } elseif ($nextBadge === null) {
        $nextBadge = $badge;
    }
}

$progressPercent = 100;
$pointsToNextBadge = 0;
if ($nextBadge !== null) {
    $pointsToNextBadge = $nextBadge['threshold'] - $totalPoints;
    $progressRange = $nextBadge['threshold'] - $previousThreshold;
    $progressPercent = (int)round(($totalPoints - $previousThreshold) / $progressRange * 100);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My rewards | CleanCity</title>
    <link rel="stylesheet" href="assets/style.css?v=11">
    <script src="assets/loading.js?v=1"></script>
</head>
<body>
<?php require __DIR__ . '/includes/loading_screen.php'; ?>
<nav class="navbar">
    <a class="brand" href="index.php">♻ CleanCity</a>
    <div>
        <a href="index.php">Home</a>
        <?php if ($isDemoMode): ?>
            <a href="login.php">Sign in</a>
        <?php else: ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="report.php">New report</a>
            <a href="pickup.php">Request pickup</a>
            <a href="rewards.php" aria-current="page">Rewards</a>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </div>
</nav>
<main class="rewards-page">
    <section class="rewards-hero" aria-labelledby="rewards-title">
        <div>
            <span class="rewards-eyebrow">YOUR CLEAN CITY CONTRIBUTION</span>
            <h1 id="rewards-title">My eco rewards</h1>
            <p>Welcome, <?= e($userName) ?>. Every completed report or pickup helps make the neighbourhood cleaner.</p>
        </div>
        <div class="rewards-score" aria-label="<?= number_format($totalPoints) ?> eco points">
            <strong><?= number_format($totalPoints) ?></strong>
            <span>eco points</span>
        </div>
    </section>

    <?php if ($isDemoMode): ?>
        <aside class="rewards-demo-notice" role="note">
            <strong>Demo preview</strong>
            <span>These sample points and requests are not connected to an account.</span>
            <a href="login.php">Sign in to view your rewards</a>
        </aside>
    <?php endif; ?>

    <section class="rewards-summary" aria-label="Rewards summary">
        <article class="rewards-stat">
            <span class="rewards-stat-icon" aria-hidden="true">✅</span>
            <div><strong><?= number_format($completedRequests) ?></strong><span>Completed requests</span></div>
        </article>
        <article class="rewards-stat">
            <span class="rewards-stat-icon" aria-hidden="true">🏅</span>
            <div><strong><?= count($badges) ? $unlockedBadges . ' / ' . count($badges) : '0' ?></strong><span>Badges unlocked</span></div>
        </article>
        <article class="rewards-stat">
            <span class="rewards-stat-icon" aria-hidden="true">🌍</span>
            <div><strong>10 points</strong><span>Per completed request</span></div>
        </article>
    </section>

    <section class="rewards-progress" aria-labelledby="rewards-progress-title">
        <div class="rewards-section-heading">
            <div>
                <span class="eyebrow">KEEP IT GOING</span>
                <h2 id="rewards-progress-title">Your next milestone</h2>
            </div>
            <?php if ($nextBadge): ?>
                <span class="rewards-milestone"><?= e($nextBadge['icon']) ?> <?= e($nextBadge['title']) ?></span>
            <?php endif; ?>
        </div>
        <?php if ($nextBadge): ?>
            <p>Earn <?= number_format($pointsToNextBadge) ?> more points to unlock your next badge.</p>
            <div class="rewards-progress-track" role="progressbar" aria-label="Progress to <?= e($nextBadge['title']) ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $progressPercent ?>">
                <span style="width: <?= $progressPercent ?>%"></span>
            </div>
        <?php else: ?>
            <p>You’ve unlocked every badge. Thanks for helping keep CleanCity green!</p>
            <div class="rewards-progress-track" role="progressbar" aria-label="All reward badges unlocked" aria-valuemin="0" aria-valuemax="100" aria-valuenow="100">
                <span style="width: 100%"></span>
            </div>
        <?php endif; ?>
    </section>

    <section class="rewards-badge-section" aria-labelledby="rewards-badges-title">
        <div class="rewards-section-heading">
            <div>
                <span class="eyebrow">SMALL ACTIONS, BIG IMPACT</span>
                <h2 id="rewards-badges-title">Community badges</h2>
            </div>
            <p class="muted">Badges unlock automatically as you earn points.</p>
        </div>
        <div class="rewards-badges">
            <?php foreach ($badges as $badge): ?>
                <?php $isUnlocked = $totalPoints >= $badge['threshold']; ?>
                <article class="reward-badge <?= $isUnlocked ? 'is-unlocked' : 'is-locked' ?>">
                    <span class="reward-badge-icon" aria-hidden="true"><?= e($badge['icon']) ?></span>
                    <div class="reward-badge-copy">
                        <h3><?= e($badge['title']) ?></h3>
                        <p><?= e($badge['description']) ?></p>
                        <span class="reward-badge-state">
                            <?= $isUnlocked ? 'Unlocked' : number_format($badge['threshold']) . ' points' ?>
                        </span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="rewards-history-section" aria-labelledby="rewards-history-title">
        <div class="rewards-section-heading">
            <div>
                <span class="eyebrow">YOUR ACTIVITY</span>
                <h2 id="rewards-history-title">Recent points earned</h2>
            </div>
        </div>
        <?php if ($rewardHistory): ?>
            <div class="table-wrap">
                <table class="rewards-history-table">
                    <thead>
                        <tr><th>Completed request</th><th>Waste type</th><th>Points</th><th>Earned</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rewardHistory as $reward): ?>
                            <tr>
                                <td><?= e($reward['title']) ?></td>
                                <td><?= e($reward['category']) ?></td>
                                <td><strong>+<?= (int)$reward['points'] ?></strong></td>
                                <td><?= e(date('d M Y', strtotime($reward['created_at']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="rewards-empty">No points yet. Complete a report or pickup request to earn your first 10 eco points.</p>
        <?php endif; ?>
    </section>
</main>
<footer>CleanCity • Responsible waste management</footer>
</body>
</html>
