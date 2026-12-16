<?php
// INS3064 - Week 03 - Homework 03 (step 2 of 3): survey.php
session_start();

// Go back to the first step when there is no registration data.
if (empty($_SESSION["register"])) {
    header("Location: register.php");
    exit;
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

$languages  = ["PHP", "JavaScript", "Python", "Java", "C++", "Other"];
$levels     = ["Beginner", "Intermediate", "Advanced"];
$interests  = ["Web development", "Databases", "Mobile apps", "Data science", "Cyber security", "Game development"];

$errors = [];
$old = ["language" => "", "level" => "", "interests" => []];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["language"]  = $_POST["language"] ?? "";
    $old["level"]     = $_POST["level"] ?? "";
    $old["interests"] = $_POST["interests"] ?? [];

    if (!in_array($old["language"], $languages, true)) {
        $errors["language"] = "Please choose a language.";
    }
    if (!in_array($old["level"], $levels, true)) {
        $errors["level"] = "Please choose your experience level.";
    }
    // Keep only values from the allowed list, at least one is required.
    $old["interests"] = array_values(array_intersect((array) $old["interests"], $interests));
    if (count($old["interests"]) < 1) {
        $errors["interests"] = "Select at least one interest.";
    }

    if (!$errors) {
        // Merge the survey answers into the existing session data.
        $_SESSION["register"] = array_merge($_SESSION["register"], [
            "language"  => $old["language"],
            "level"     => $old["level"],
            "interests" => $old["interests"],
        ]);
        header("Location: summary.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Survey</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 460px; margin: 40px auto; }
        label.title { display: block; margin-top: 14px; font-weight: bold; }
        select { width: 100%; padding: 8px; }
        .err { color: #c0392b; font-size: 13px; display: block; }
        button { margin-top: 16px; padding: 8px 18px; }
    </style>
</head>
<body>
    <h1>Step 2: Survey</h1>
    <p>Hello, <?= e($_SESSION["register"]["name"]) ?>!</p>
    <form method="post">
        <label class="title">Favourite language</label>
        <select name="language">
            <option value="">-- choose --</option>
            <?php foreach ($languages as $l): ?>
                <option value="<?= e($l) ?>" <?= $old["language"] === $l ? "selected" : "" ?>><?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
        <span class="err"><?= e($errors["language"] ?? "") ?></span>

        <label class="title">Experience level</label>
        <?php foreach ($levels as $lv): ?>
            <label><input type="radio" name="level" value="<?= e($lv) ?>" <?= $old["level"] === $lv ? "checked" : "" ?>> <?= e($lv) ?></label>
        <?php endforeach; ?>
        <span class="err"><?= e($errors["level"] ?? "") ?></span>

        <label class="title">Interests (choose at least one)</label>
        <?php foreach ($interests as $i): ?>
            <label><input type="checkbox" name="interests[]" value="<?= e($i) ?>" <?= in_array($i, $old["interests"], true) ? "checked" : "" ?>> <?= e($i) ?></label>
        <?php endforeach; ?>
        <span class="err"><?= e($errors["interests"] ?? "") ?></span>

        <button type="submit">Finish</button>
    </form>
</body>
</html>
