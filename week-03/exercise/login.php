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
        :root { --ocean: #0b5c8e; --ocean2: #1ca3c7; --ink: #12344d; --line: #cfe6f2; }
        * { box-sizing: border-box; }
        html { background: linear-gradient(160deg, #d6eefa 0%, #eaf4fb 45%, #c4e6f5 100%); min-height: 100%; }
        body { font-family: "Segoe UI", system-ui, Arial, sans-serif; color: var(--ink); line-height: 1.5;
               max-width: 600px; margin: 40px auto; padding: 28px 32px 32px; background: #fff;
               border-radius: 18px; border-top: 6px solid var(--ocean2);
               box-shadow: 0 12px 40px rgba(11, 92, 142, .18); }
        h1 { color: var(--ocean); font-size: 28px; margin: 0 0 18px; letter-spacing: -.3px; }
        h2 { color: var(--ocean); font-size: 20px; margin: 26px 0 10px; }
        p { margin: 8px 0; }
        a { color: var(--ocean2); font-weight: 600; }
        label { display: block; margin-top: 14px; font-weight: 600; font-size: 14px; }
        input[type=text], input[type=password], input[type=number], select, textarea {
            width: 100%; padding: 11px 14px; margin-top: 6px; border: 1.5px solid var(--line);
            border-radius: 10px; background: #f6fbfe; font: inherit; color: var(--ink);
            transition: border-color .2s, box-shadow .2s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--ocean2);
            box-shadow: 0 0 0 4px rgba(28, 163, 199, .18); background: #fff; }
        input[type=radio], input[type=checkbox] { accent-color: var(--ocean2); width: 16px; height: 16px; margin-right: 6px; }
        button { margin-top: 18px; padding: 11px 26px; border: 0; border-radius: 10px; cursor: pointer;
                 color: #fff; font: inherit; font-weight: 600; background: linear-gradient(135deg, var(--ocean), var(--ocean2));
                 box-shadow: 0 6px 16px rgba(11, 92, 142, .28); transition: transform .15s, box-shadow .15s; }
        button:hover:not([disabled]) { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(11, 92, 142, .35); }
        button[disabled], input[disabled] { opacity: .5; cursor: not-allowed; }
        .err { display: block; margin-top: 4px; color: #c0392b; font-size: 13px; }
        .error, .box-err { background: #fdecea; border: 1px solid #f5b7b1; color: #922b21; padding: 12px 16px;
                           border-radius: 10px; margin: 14px 0; }
        .result, .box-ok, .ok, .thanks { background: #e6f7ef; border: 1px solid #a9dfc0; color: #1d6b43;
                           padding: 12px 16px; border-radius: 10px; margin: 14px 0; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 14px;
                border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
        th, td { padding: 10px 12px; text-align: center; border-bottom: 1px solid #e3f1f8; }
        th { background: linear-gradient(135deg, var(--ocean), var(--ocean2)); color: #fff; font-weight: 600; }
        tr:last-child td, tr:last-child th { border-bottom: 0; }
        tr:nth-child(even) td { background: #f6fbfe; }
        body { max-width: 420px; }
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
