<?php
// INS3064 - Week 03 - Exercise A: contact.php
$errors  = [];
$success = false;
$name = $email = $phone = $message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = trim($_POST["name"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $phone   = trim($_POST["phone"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (mb_strlen($name) < 2) {
        $errors["name"] = "Name must have at least 2 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }
    if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
        $errors["phone"] = "Phone must contain 10 to 11 digits.";
    }
    if (mb_strlen($message) < 10) {
        $errors["message"] = "Message must have at least 10 characters.";
    }
    $success = empty($errors);
}

// Short helper so every output is escaped.
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        .err { color: #c0392b; font-size: 13px; }
        .box-ok  { background: #d4edda; border: 1px solid #28a745; padding: 12px; border-radius: 6px; }
        .box-err { background: #f8d7da; border: 1px solid #dc3545; padding: 12px; border-radius: 6px; }
        button { margin-top: 14px; padding: 8px 18px; }
    </style>
</head>
<body>
    <h1>Contact us</h1>

    <?php if ($success): ?>
        <div class="box-ok">Thank you, <?= e($name) ?>! Your message has been sent.</div>
    <?php elseif ($errors): ?>
        <div class="box-err">Please fix the errors below.</div>
    <?php endif; ?>

    <form method="post" novalidate>
        <label>Name</label>
        <input type="text" name="name" value="<?= e($name) ?>">
        <span class="err"><?= e($errors["name"] ?? "") ?></span>

        <label>Email</label>
        <input type="text" name="email" value="<?= e($email) ?>">
        <span class="err"><?= e($errors["email"] ?? "") ?></span>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= e($phone) ?>">
        <span class="err"><?= e($errors["phone"] ?? "") ?></span>

        <label>Message</label>
        <textarea name="message" rows="5"><?= e($message) ?></textarea>
        <span class="err"><?= e($errors["message"] ?? "") ?></span>

        <button type="submit">Send</button>
    </form>
</body>
</html>
