<?php
require_once "config.php";
$stats = get_public_stats($pdo);
$total = $stats['total'];
$pending = $stats['pending'];
$inProgress = $stats['inProgress'];
$resolved = $stats['completed'];
$chartScale = max(1, $pending, $inProgress, $resolved);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>CleanCity | Waste Management</title><link rel="stylesheet" href="assets/style.css?v=11"><script src="assets/loading.js?v=1"></script>
</head>
<body>
<?php require __DIR__ . '/includes/loading_screen.php'; ?>

<nav class="navbar">
    <a class="brand" href="index.php">♻ CleanCity</a>

    <div>
        <a href="index.php">Home</a>

        <a href="report.php">Report Waste</a>
        <a href="pickup.php">Request Pickup</a>

        <?php if (!empty($_SESSION['user'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a class="nav-cta" href="register.php">Register</a>
        <?php endif; ?>

        <?php if (empty($_SESSION['user'])): ?>
            <a href="rewards.php?demo=1">Rewards</a>
        <?php elseif (!is_admin()): ?>
            <a href="rewards.php">Rewards</a>
        <?php endif; ?>

        <a href="feedback.php">Feedback</a>
    </div>
</nav>
<header class="hero">

    <!-- Floating Green Leaves -->
    <div class="floating-leaves">
        <span>🍃</span>
        <span>🌿</span>
        <span>🍃</span>
        <span>🌱</span>
        <span>🍃</span>
        <span>🌿</span>
    </div>

    <div class="hero-content">

<span class="eyebrow"><span class="eyebrow-dot"></span>A cleaner tomorrow starts today</span>
<h1>Keep your city<br><span>clean and green.</span></h1>
<p>Report uncollected garbage, track collection requests, and help build a healthier community.</p>
<div class="hero-actions">
    <a class="button" href="report.php">Report a waste issue <span aria-hidden="true">→</span></a>
    <a class="hero-link" href="#how-it-works">See how it works <span aria-hidden="true">↓</span></a>
</div>
</div>
<div class="hero-art" aria-label="CleanCity recycling service">
    <div class="hero-orbit hero-orbit-one"></div>
    <div class="hero-orbit hero-orbit-two"></div>
    <div class="hero-visual">
        <span class="hero-recycle">♻</span>
        <span class="hero-visual-ring"></span>
    </div>
    <div class="hero-float-card hero-float-card-top">
        <span>🌿</span>
        <div><strong>Greener streets</strong><small>Better together</small></div>
    </div>
    <div class="hero-float-card hero-float-card-bottom">
        <span>✓</span>
        <div><strong>Track every pickup</strong><small>Real-time updates</small></div>
    </div>
</div>
</header>
<section class="feedback-bar" data-reveal>
<div class="feedback-copy">
<span class="eyebrow">Resident feedback</span>
<p>“Fast responses, cleaner streets, and a community that feels heard.”</p>
</div>
<div class="feedback-metrics">
<div><strong>4.9/5</strong><span>Community rating</span></div>
<div><strong>1.2k+</strong><span>Residents active</span></div>
</div>
</section>
<section class="stats" data-reveal>
<div class="stat"><strong data-live-count="total"><?= $total ?></strong><span>Reports received</span></div>
<div class="stat"><strong data-live-count="pending"><?= $pending ?></strong><span>Pending requests</span></div>
<div class="stat"><strong data-live-count="completed"><?= $resolved ?></strong><span>Completed requests</span></div>
</section>
<section class="live-chart-section" aria-labelledby="live-chart-title">
    <div class="live-chart-heading">
        <div>
            <span class="eyebrow">LIVE COMMUNITY DATA</span>
            <h2 id="live-chart-title">Waste collection progress</h2>
            <p class="muted">Requests grouped by their current status.</p>
        </div>
        <p id="live-chart-status" class="live-chart-status" role="status" aria-live="polite">Connecting to live data...</p>
    </div>
    <div
        class="live-chart-bars"
        data-live-chart
        data-endpoint="stats.php"
        role="img"
        aria-label="Waste requests by status: <?= $pending ?> pending, <?= $inProgress ?> in progress, <?= $resolved ?> completed."
    >
        <div class="live-chart-column">
            <strong class="live-chart-value" data-chart-count="pending"><?= $pending ?></strong>
            <div class="live-chart-track"><span class="live-chart-bar pending" data-chart-bar="pending" style="height: <?= $pending / $chartScale * 100 ?>%"></span></div>
            <span class="live-chart-label">Pending</span>
        </div>
        <div class="live-chart-column">
            <strong class="live-chart-value" data-chart-count="inProgress"><?= $inProgress ?></strong>
            <div class="live-chart-track"><span class="live-chart-bar in-progress" data-chart-bar="inProgress" style="height: <?= $inProgress / $chartScale * 100 ?>%"></span></div>
            <span class="live-chart-label">In progress</span>
        </div>
        <div class="live-chart-column">
            <strong class="live-chart-value" data-chart-count="completed"><?= $resolved ?></strong>
            <div class="live-chart-track"><span class="live-chart-bar completed" data-chart-bar="completed" style="height: <?= $resolved / $chartScale * 100 ?>%"></span></div>
            <span class="live-chart-label">Completed</span>
        </div>
    </div>
</section>
<section class="section" id="how-it-works"><div class="section-heading" data-reveal><span class="eyebrow">How it works</span><h2>Small actions. Big impact.</h2></div>
<div class="cards" data-reveal-group>
<article class="card" data-reveal><div class="card-icon">📝</div><h3>1. Report</h3><p>Submit the location and type of waste that needs attention.</p></article>
<article class="card" data-reveal><div class="card-icon">🚛</div><h3>2. Collection</h3><p>Our team reviews the report and schedules waste collection.</p></article>
<article class="card" data-reveal><div class="card-icon">🌱</div><h3>3. Cleaner city</h3><p>Track progress and contribute to a cleaner neighbourhood.</p></article>
</div></section>
<section class="how-to-section" aria-labelledby="how-to-title">
    <div class="how-to-content" data-reveal>
        <span class="eyebrow">YOUR CLEAN CITY STARTS HERE</span>
        <h2 id="how-to-title">How to use CleanCity</h2>
        <p>Watch the quick guide to report waste, schedule a pickup, and follow its progress.</p>
        <ol class="how-to-steps">
            <li><span>01</span><strong>Create an account or sign in</strong></li>
            <li><span>02</span><strong>Report an issue with its location</strong></li>
            <li><span>03</span><strong>Choose a date to request pickup</strong></li>
            <li><span>04</span><strong>Track updates from your dashboard</strong></li>
        </ol>
    </div>
    <div class="how-to-video-frame" data-reveal>
        <video class="how-to-video" data-tutorial-video controls muted playsinline preload="metadata" poster="assets/how-to-use-poster.svg" aria-label="How to use the CleanCity waste management app">
            <source src="assets/how-to-use.mp4" type="video/mp4">
            Your browser does not support HTML video. Use the steps beside the video to get started.
        </video>
        <div class="how-to-video-assistant">
            <button class="how-to-voice-button" type="button" data-voice-toggle aria-pressed="false">
                Enable voice assistant
            </button>
            <p class="how-to-video-note" data-voice-status role="status" aria-live="polite">
                Video and voice narration start automatically when supported. Use the button if narration is blocked.
            </p>
        </div>
    </div>
</section>
<section class="topics-section">
    <div class="section-heading" data-reveal>
        <h2>Explore Waste Management</h2>
        <p>Small steps towards a cleaner and greener future.</p>
    </div>

    <div class="topics-grid" data-reveal-group>
        <div class="topic-card" data-reveal>
            <h3>♻️ Waste Segregation</h3>
            <p>Separate wet, dry and hazardous waste for proper disposal.</p>
        </div>

        <div class="topic-card" data-reveal>
            <h3>🌱 Recycling and Reuse</h3>
            <p>Recycle useful materials and reduce environmental pollution.</p>
        </div>

        <div class="topic-card" data-reveal>
            <h3>🚛 Waste Collection</h3>
            <p>Report garbage problems and support regular waste collection.</p>
        </div>

        <div class="topic-card" data-reveal>
            <h3>🌍 Clean Environment</h3>
            <p>Help keep streets, parks and public places clean.</p>
        </div>

        <div class="topic-card" data-reveal>
            <h3>🤝 Community Participation</h3>
            <p>Work together to build a cleaner and healthier community.</p>
        </div>

        <div class="topic-card" data-reveal>
            <h3>📋 Complaint Tracking</h3>
            <p>Submit complaints and track their status online.</p>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section class="about-section">
    <div class="about-content" data-reveal>
        <h2>About CleanCity</h2>
        <p>
            CleanCity is an online Waste Management Portal designed
            to help citizens report waste-related problems and support
            a cleaner and healthier environment.
        </p>
        <p>
            Our platform connects citizens and administrators to make
            waste collection and complaint management easier, faster
            and more effective.
        </p>
    </div>
</section>

<!-- Our Mission Section -->
<section class="mission-section">
    <h2 data-reveal>Our Mission</h2>
    <p class="mission-intro" data-reveal>
        Our mission is to create a cleaner, greener and healthier
        community through responsible waste management.
    </p>

    <div class="mission-grid" data-reveal-group>
        <div class="mission-card" data-reveal>
            <h3>🌱 Reduce Pollution</h3>
            <p>Promote proper waste disposal and reduce environmental pollution.</p>
        </div>

        <div class="mission-card" data-reveal>
            <h3>♻️ Promote Recycling</h3>
            <p>Encourage recycling and reuse to reduce unnecessary waste.</p>
        </div>

        <div class="mission-card" data-reveal>
            <h3>🏙️ Clean Communities</h3>
            <p>Encourage everyone to participate in keeping their surroundings clean.</p>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-section">
    <h2 data-reveal>How It Works</h2>
    <p class="how-intro" data-reveal>
        Managing waste problems is simple with CleanCity.
    </p>

    <div class="steps-grid" data-reveal-group>
        <div class="step-card" data-reveal>
            <div class="step-number">1</div>
            <h3>Create an Account</h3>
            <p>Register or log in to your CleanCity account.</p>
        </div>

        <div class="step-card" data-reveal>
            <div class="step-number">2</div>
            <h3>Report Waste</h3>
            <p>Submit a complaint with the waste category and location.</p>
        </div>

        <div class="step-card" data-reveal>
            <div class="step-number">3</div>
            <h3>Track Complaint</h3>
            <p>Check the progress of your submitted complaint.</p>
        </div>

        <div class="step-card" data-reveal>
            <div class="step-number">4</div>
            <h3>Get Updates</h3>
            <p>Receive notifications when your complaint status changes.</p>
        </div>
    </div>
</section>

<footer data-reveal>© <?= date('Y') ?> CleanCity Waste Management Portal</footer>
<script src="assets/tutorial-voice.js?v=1"></script>
<script src="assets/live-chart.js?v=2"></script>
<script src="assets/home-animations.js?v=1"></script>
</body></html>