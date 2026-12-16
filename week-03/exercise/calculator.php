<?php
// INS3064 - Week 03 - Exercise B: calculator.php
$a = $_POST["a"] ?? "";
$b = $_POST["b"] ?? "";
$op = $_POST["op"] ?? "+";
$result = null;
$error  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!is_numeric($a) || !is_numeric($b)) {
        $error = "Both inputs must be numbers.";
    } elseif (!in_array($op, ["+", "-", "*", "/"], true)) {
        $error = "Invalid operation.";
    } elseif ($op === "/" && (float) $b === 0.0) {
        $error = "Cannot divide by zero.";   // division-by-zero check
    } else {
        $x = (float) $a;
        $y = (float) $b;
        switch ($op) {
            case "+": $value = $x + $y; break;
            case "-": $value = $x - $y; break;
            case "*": $value = $x * $y; break;
            default:  $value = $x / $y;
        }
        $symbols = ["+" => "+", "-" => "−", "*" => "×", "/" => "÷"];
        $result = "$a {$symbols[$op]} $b = " . round($value, 4);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; }
        input, select, button { padding: 8px; margin: 4px 0; width: 100%; box-sizing: border-box; }
        .result { background: #d4edda; padding: 10px; border-radius: 6px; margin-top: 12px; }
        .error  { background: #f8d7da; padding: 10px; border-radius: 6px; margin-top: 12px; }
    </style>
</head>
<body>
    <h1>Calculator</h1>
    <form method="post">
        <input type="text" name="a" placeholder="First number" value="<?= htmlspecialchars($a) ?>">
        <select name="op">
            <?php foreach (["+" => "+ Add", "-" => "− Subtract", "*" => "× Multiply", "/" => "÷ Divide"] as $v => $label): ?>
                <option value="<?= $v ?>" <?= $op === $v ? "selected" : "" ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="b" placeholder="Second number" value="<?= htmlspecialchars($b) ?>">
        <button type="submit">Calculate</button>
    </form>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($result): ?><div class="result"><?= htmlspecialchars($result) ?></div><?php endif; ?>
</body>
</html>
