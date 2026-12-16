<?php
// INS3064 - Week 02 - Exercise A: bmi.php

// Calculate BMI = weight (kg) / height (m)^2, rounded to 2 decimals.
function calculateBmi(float $weightKg, float $heightM): float
{
    return round($weightKg / ($heightM * $heightM), 2);
}

// Return the category for a BMI value.
function bmiCategory(float $bmi): string
{
    if ($bmi < 18.5) {
        return "Underweight";
    } elseif ($bmi < 25) {
        return "Normal";
    } elseif ($bmi < 30) {
        return "Overweight";
    }
    return "Obese";
}

// Three built-in test cases (bonus) plus the user's own input.
$tests = [
    ["label" => "Test 1", "weight" => 50, "height" => 1.70],
    ["label" => "Test 2", "weight" => 65, "height" => 1.70],
    ["label" => "Test 3", "weight" => 95, "height" => 1.70],
];

$result = null;
$error  = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $weight = $_POST["weight"] ?? "";
    $height = $_POST["height"] ?? "";
    if (!is_numeric($weight) || !is_numeric($height) || $weight <= 0 || $height <= 0) {
        $error = "Please enter positive numbers for weight and height.";
    } else {
        $bmi    = calculateBmi((float) $weight, (float) $height);
        $result = ["bmi" => $bmi, "category" => bmiCategory($bmi)];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BMI Calculator</title>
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
        th, td { text-align: left; }
    </style>
</head>
<body>
    <h1>BMI Calculator</h1>
    <form method="post">
        <label>Weight (kg)</label>
        <input type="text" name="weight" value="<?= htmlspecialchars($_POST["weight"] ?? "") ?>">
        <label>Height (m)</label>
        <input type="text" name="height" value="<?= htmlspecialchars($_POST["height"] ?? "") ?>">
        <button type="submit">Calculate</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($result): ?>
        <p class="result">BMI: <strong><?= $result["bmi"] ?></strong> - <?= $result["category"] ?></p>
    <?php endif; ?>

    <h2>Test cases</h2>
    <table>
        <tr><th>Case</th><th>Weight</th><th>Height</th><th>BMI</th><th>Category</th></tr>
        <?php foreach ($tests as $t): $b = calculateBmi($t["weight"], $t["height"]); ?>
            <tr>
                <td><?= $t["label"] ?></td><td><?= $t["weight"] ?></td><td><?= $t["height"] ?></td>
                <td><?= $b ?></td><td><?= bmiCategory($b) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
