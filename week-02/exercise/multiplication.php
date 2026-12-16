<?php
// INS3064 - Week 02 - Exercise B: multiplication.php
// Multiplication table from 2 to 9, built with nested for loops.

// Bonus helper: is $n a perfect square?
function isPerfectSquare(int $n): bool
{
    $root = (int) sqrt($n);
    return $root * $root === $n;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Multiplication Table</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: center; }
        th { background: #2c3e50; color: #fff; }
        tr.even td { background: #ecf0f1; }
        td.ten { background: #f9e79f !important; font-weight: bold; }     /* multiples of 10 */
        td.square { background: #aed6f1 !important; font-weight: bold; }  /* perfect squares */
    </style>
</head>
<body>
    <h1>Multiplication Table (2 - 9)</h1>
    <table>
        <tr>
            <th>x</th>
            <?php for ($col = 2; $col <= 9; $col++): ?>
                <th><?= $col ?></th>
            <?php endfor; ?>
        </tr>
        <?php for ($row = 2; $row <= 9; $row++): ?>
            <tr class="<?= $row % 2 === 0 ? "even" : "" ?>">
                <th><?= $row ?></th>
                <?php for ($col = 2; $col <= 9; $col++):
                    $value = $row * $col;
                    $class = "";
                    if ($value % 10 === 0) {
                        $class = "ten";
                    } elseif (isPerfectSquare($value)) {
                        $class = "square";
                    }
                ?>
                    <td class="<?= $class ?>"><?= $value ?></td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>
    <p>Yellow = multiple of 10, blue = perfect square.</p>
</body>
</html>
