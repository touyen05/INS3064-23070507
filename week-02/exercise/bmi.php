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
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; }
        input { padding: 6px; margin: 4px 0; width: 100%; box-sizing: border-box; }
        button { padding: 8px 16px; margin-top: 8px; }
        .error { color: #c0392b; }
        .result { background: #e8f6ef; padding: 10px; border-radius: 6px; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        td, th { border: 1px solid #ccc; padding: 6px; text-align: left; }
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
