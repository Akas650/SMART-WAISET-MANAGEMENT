<?php
require_once "config.php";
require_login();

$error = "";
$pickupDate = "";
$category = "";
$location = "";
$notes = "";
$allowed = ['Household','Plastic','E-waste','Organic','Construction','Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickupDate = is_string($_POST['pickup_date'] ?? null) ? trim($_POST['pickup_date']) : '';
    $category = is_string($_POST['category'] ?? null) ? $_POST['category'] : '';
    $location = is_string($_POST['location'] ?? null) ? trim($_POST['location']) : '';
    $notes = is_string($_POST['notes'] ?? null) ? trim($_POST['notes']) : '';
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $pickupDate);

    if (
        !$date ||
        $date->format('Y-m-d') !== $pickupDate ||
        $date < new DateTimeImmutable('today') ||
        !in_array($category, $allowed, true) ||
        $location === ''
    ) {
        $error = "Please enter a valid pickup date, waste type, and address.";
    } else {
        $description = "Preferred pickup date: " . $date->format('d M Y');
        if ($notes !== '') {
            $description .= "\n" . $notes;
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO complaints (user_id, title, category, location, description)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $_SESSION['user']['id'],
                "Pickup request — " . $date->format('d M Y'),
                $category,
                $location,
                $description
            ]);
            $requestId = $pdo->lastInsertId();

            $notification = $pdo->prepare(
                "INSERT INTO notifications (user_id, message)
                 VALUES (?, ?)"
            );
            $notification->execute([
                $_SESSION['user']['id'],
                "Your pickup request for " . $date->format('d M Y') . " has been received."
            ]);

            $adminNotification = $pdo->prepare(
                "INSERT INTO notifications (user_id, message)
                 SELECT id, ? FROM users WHERE role='admin'"
            );
            $adminNotification->execute([
                "New pickup request #{$requestId} has been received."
            ]);

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        set_flash('success', 'Your pickup request has been submitted successfully.');
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Request a pickup | CleanCity</title>
    <link rel="stylesheet" href="assets/style.css?v=5">
    <script src="assets/loading.js?v=1"></script>
</head>
<body>
<?php require __DIR__ . '/includes/loading_screen.php'; ?>
<nav class="navbar">
    <a class="brand" href="index.php">♻ CleanCity</a>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="report.php">Report Waste</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>
<main class="form-wrap wide">
    <form class="panel" method="post">
        <span class="eyebrow">Convenient waste collection</span>
        <h1>Request a pickup</h1>
        <p class="muted">Choose a preferred date and tell us where the waste should be collected.</p>

        <?php if ($error): ?>
            <div class="alert" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <label for="pickup-date">Preferred pickup date</label>
        <input id="pickup-date" type="date" name="pickup_date" min="<?= e(date('Y-m-d')) ?>" value="<?= e($pickupDate) ?>" required>

        <label for="category">Waste type</label>
        <select id="category" name="category" required>
            <option value="">Choose waste type</option>
            <?php foreach ($allowed as $item): ?>
                <option value="<?= e($item) ?>" <?= $category === $item ? 'selected' : '' ?>><?= e($item) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="location">Pickup address</label>
        <input id="location" name="location" maxlength="255" value="<?= e($location) ?>" placeholder="Street, area, and landmark" required>

        <label for="notes">Pickup instructions (optional)</label>
        <textarea id="notes" name="notes" rows="4" placeholder="Add any useful collection details"><?= e($notes) ?></textarea>

        <button class="button full" type="submit">Submit pickup request</button>
    </form>
</main>
</body>
</html>
