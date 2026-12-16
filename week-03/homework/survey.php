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
        label.title { margin-top: 18px; }
        label:not(.title) { font-weight: 400; margin-top: 8px; }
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
