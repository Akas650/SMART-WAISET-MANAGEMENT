<?php
require_once "config.php";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
        header("Location: dashboard.php"); exit;
    }
    $error = "Invalid email or password.";
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | CleanCity</title><link rel="stylesheet" href="assets/style.css?v=5"><script src="assets/loading.js?v=1"></script></head><body>
<?php require __DIR__ . '/includes/loading_screen.php'; ?>
<nav class="navbar"><a class="brand" href="index.php">♻ CleanCity</a><div><a href="index.php">Home</a><a href="register.php">Register</a></div></nav>
<main class="form-wrap"><form class="panel" method="post"><span class="eyebrow">Welcome back</span><h1>Login</h1>
<?php if(isset($_GET['registered'])): ?><div class="success">Account created. Please log in.</div><?php endif; ?>
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<label>Email address</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" required>
<button class="button full">Login</button><p class="muted">New here? <a href="register.php">Create an account</a></p>
</form></main></body></html>