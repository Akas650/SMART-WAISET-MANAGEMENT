
<?php
require_once 'config.php';
require_login();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $error = "Please select a rating from 1 to 5.";
    } elseif ($message === '') {
        $error = "Please enter your feedback.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO feedback (user_id, rating, message)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user']['id'],
            $rating,
            $message
        ]);

        $success = "Thank you! Your feedback has been submitted.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feedback | CleanCity</title>
    <link rel="stylesheet" href="assets/style.css?v=5">
    <script src="assets/loading.js?v=1"></script>
</head>
<body>
<?php require __DIR__ . '/includes/loading_screen.php'; ?>
<nav class="navbar">
    <a class="brand" href="index.php">♻ CleanCity</a>
    <div>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="report.php">Report Waste</a>
        <a href="pickup.php">Request Pickup</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>
<main class="feedback-section">
    <div class="feedback-box">
        <span class="eyebrow">YOUR VOICE MATTERS</span>
        <h2>Share Your Feedback</h2>
        <p>Help us make CleanCity better. We value your opinion!</p>

        <?php if ($success): ?>
            <div class="feedback-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="feedback-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="feedback.php">
            <label>Rate Our Service</label>

            <select name="rating" required aria-label="Rate our service">
                <option value="">Select your rating</option>
                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                <option value="4">⭐⭐⭐⭐ Very Good</option>
                <option value="3">⭐⭐⭐ Good</option>
                <option value="2">⭐⭐ Fair</option>
                <option value="1">⭐ Poor</option>
            </select>

            <label>Your Feedback</label>

            <textarea
                name="message"
                rows="5"
                placeholder="Write your suggestions or experience..."
                required
            ></textarea>

            <button type="submit">Submit Feedback</button>
        </form>
    </div>
</main>
<footer>© <?= date('Y') ?> CleanCity Waste Management Portal</footer>
</body>
</html>
