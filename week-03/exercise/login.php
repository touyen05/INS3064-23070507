<?php
// INS3064 - Week 03 - Exercise C (bonus): login.php
// Session-based login with a lock after 3 failed attempts.
session_start();

const MAX_ATTEMPTS = 3;

// Reset link: clear the counter and go back to the form.
if (isset($_GET["reset"])) {
    unset($_SESSION["attempts"], $_SESSION["user"]);
    header("Location: login.php");
    exit;
}

$_SESSION["attempts"] = $_SESSION["attempts"] ?? 0;
$locked  = $_SESSION["attempts"] >= MAX_ATTEMPTS;
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$locked) {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "admin" && $password === "123456") {
        $_SESSION["user"]     = $username;
        $_SESSION["attempts"] = 0;
    } else {
        $_SESSION["attempts"]++;
        $left   = MAX_ATTEMPTS - $_SESSION["attempts"];
        $locked = $left <= 0;
        $message = $locked ? "Too many failed attempts. The form is locked."
                           : "Wrong username or password. Attempts left: $left.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 360px; margin: 60px auto; }
        input, button { width: 100%; padding: 8px; margin: 4px 0; box-sizing: border-box; }
        .error { color: #c0392b; }
        .ok { background: #d4edda; padding: 12px; border-radius: 6px; }
    </style>
</head>
<body>
    <h1>Login</h1>
    <?php if (!empty($_SESSION["user"])): ?>
        <p class="ok">Welcome, <?= htmlspecialchars($_SESSION["user"]) ?>! You are logged in.</p>
        <a href="?reset=1">Log out</a>
    <?php else: ?>
        <?php if ($message): ?><p class="error"><?= htmlspecialchars($message) ?></p><?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" <?= $locked ? "disabled" : "" ?>>
            <input type="password" name="password" placeholder="Password" <?= $locked ? "disabled" : "" ?>>
            <button type="submit" <?= $locked ? "disabled" : "" ?>>Sign in</button>
        </form>
        <?php if ($locked): ?><p><a href="?reset=1">Reset attempts</a></p><?php endif; ?>
    <?php endif; ?>
</body>
</html>
