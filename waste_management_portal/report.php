<?php
require_once "config.php";
require_login();
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $allowed = ['Household','Plastic','E-waste','Organic','Construction','Other'];
    if ($title === '' || $location === '' || !in_array($category,$allowed,true)) {
        $error = "Please complete all required fields.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO complaints (user_id,title,category,location,description) VALUES (?,?,?,?,?)");
        $stmt->execute([$_SESSION['user']['id'],$title,$category,$location,$description]);
        set_flash('success', 'Your report has been submitted successfully.');
        header("Location: dashboard.php"); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Report waste | CleanCity</title><link rel="stylesheet" href="assets/style.css?v=5"><script src="assets/loading.js?v=1"></script></head><body>
<?php require __DIR__ . '/includes/loading_screen.php'; ?>
<nav class="navbar"><a class="brand" href="index.php">♻ CleanCity</a><div><a href="dashboard.php">Dashboard</a><a href="pickup.php">Request pickup</a><a href="logout.php">Logout</a></div></nav>
<main class="form-wrap wide"><form class="panel" method="post"><span class="eyebrow">Make a difference</span><h1>Report waste</h1>
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<label>Report title</label><input name="title" placeholder="e.g. Garbage not collected" required>
<label>Waste category</label><select name="category" required><option value="">Choose category</option><?php foreach(['Household','Plastic','E-waste','Organic','Construction','Other'] as $c): ?><option><?= e($c) ?></option><?php endforeach; ?></select>
<label>Collection location / address</label><input name="location" placeholder="Street, area, landmark" required>
<label>Description</label><textarea name="description" rows="5" placeholder="Add details that will help the collection team"></textarea>
<button class="button full">Submit report</button></form></main></body></html>