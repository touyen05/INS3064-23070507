<?php
// INS3064 - Week 03 - Homework 03 (step 1 of 3): register.php
session_start();

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

$errors = [];
$old = ["name" => "", "email" => "", "age" => "", "gender" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["name"]   = trim($_POST["name"] ?? "");
    $old["email"]  = trim($_POST["email"] ?? "");
    $old["age"]    = trim($_POST["age"] ?? "");
    $old["gender"] = $_POST["gender"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    if (mb_strlen($old["name"]) < 2) {
        $errors["name"] = "Name must have at least 2 characters.";
    }
    if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors["password"] = "Password must have at least 6 characters.";
    }
    if ($confirm !== $password) {
        $errors["confirm"] = "Passwords do not match.";
    }
    if (!ctype_digit($old["age"]) || (int) $old["age"] < 10 || (int) $old["age"] > 100) {
        $errors["age"] = "Age must be a number between 10 and 100.";
    }
    if (!in_array($old["gender"], ["male", "female", "other"], true)) {
        $errors["gender"] = "Please select a gender.";
    }

    if (!$errors) {
        // Store the data in the session (never store the plain password).
        $_SESSION["register"] = [
            "name"   => $old["name"],
            "email"  => $old["email"],
            "age"    => (int) $old["age"],
            "gender" => $old["gender"],
        ];
        header("Location: survey.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 460px; margin: 40px auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type=text], input[type=password], input[type=number] { width: 100%; padding: 8px; box-sizing: border-box; }
        .err { color: #c0392b; font-size: 13px; }
        button { margin-top: 16px; padding: 8px 18px; }
    </style>
</head>
<body>
    <h1>Step 1: Register</h1>
    <form method="post" novalidate>
        <label>Full name</label>
        <input type="text" name="name" value="<?= e($old["name"]) ?>">
        <span class="err"><?= e($errors["name"] ?? "") ?></span>

        <label>Email</label>
        <input type="text" name="email" value="<?= e($old["email"]) ?>">
        <span class="err"><?= e($errors["email"] ?? "") ?></span>

        <label>Password</label>
        <input type="password" name="password">
        <span class="err"><?= e($errors["password"] ?? "") ?></span>

        <label>Confirm password</label>
        <input type="password" name="confirm">
        <span class="err"><?= e($errors["confirm"] ?? "") ?></span>

        <label>Age</label>
        <input type="number" name="age" value="<?= e($old["age"]) ?>">
        <span class="err"><?= e($errors["age"] ?? "") ?></span>

        <label>Gender</label>
        <?php foreach (["male" => "Male", "female" => "Female", "other" => "Other"] as $v => $label): ?>
            <label style="font-weight: normal; display: inline-block; margin-right: 12px;">
                <input type="radio" name="gender" value="<?= $v ?>" <?= $old["gender"] === $v ? "checked" : "" ?>> <?= $label ?>
            </label>
        <?php endforeach; ?>
        <span class="err"><?= e($errors["gender"] ?? "") ?></span><br>

        <button type="submit">Continue</button>
    </form>
</body>
</html>
