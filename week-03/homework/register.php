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
        body { max-width: 520px; }
        label.inline { display: inline-block; font-weight: 400; margin-right: 14px; }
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
            <label class="inline">
                <input type="radio" name="gender" value="<?= $v ?>" <?= $old["gender"] === $v ? "checked" : "" ?>> <?= $label ?>
            </label>
        <?php endforeach; ?>
        <span class="err"><?= e($errors["gender"] ?? "") ?></span><br>

        <button type="submit">Continue</button>
    </form>
</body>
</html>
