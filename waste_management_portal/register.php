<?php
require_once "config.php";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Enter a name, valid email, and password with at least 6 characters.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,phone,password,role) VALUES (?,?,?,?, 'citizen')");
            $stmt->execute([$name,$email,$phone,password_hash($password, PASSWORD_DEFAULT)]);
            header("Location: login.php?registered=1"); exit;
        } catch (PDOException $ex) { $error = "That email address may already be registered."; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Register | CleanCity</title><link rel="stylesheet" href="assets/style.css?v=5"><script src="assets/loading.js?v=1"></script></head><body>
<?php require __DIR__ . '/includes/loading_screen.php'; ?>
<nav class="navbar"><a class="brand" href="index.php">♻ CleanCity</a><div><a href="index.php">Home</a><a href="login.php">Login</a></div></nav>
<main class="form-wrap"><form class="panel" method="post"><span class="eyebrow">Join the community</span><h1>Create account</h1>
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<label>Full name</label><input name="name" required value="<?= e($_POST['name'] ?? '') ?>">
<label>Email address</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
<label>Phone number</label><input name="phone" value="<?= e($_POST['phone'] ?? '') ?>">
<label>Password</label><input type="password" name="password" minlength="6" required>
<button class="button full">Register</button><p class="muted">Already registered? <a href="login.php">Login</a></p></form></main></body></html>