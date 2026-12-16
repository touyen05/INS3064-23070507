<?php
// INS3064 - Week 02 - Exercise C (bonus): primes.php

// Return true when $n is a prime number.
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }
    return true;
}

$primes = [];
for ($n = 1; $n <= 100; $n++) {
    if (isPrime($n)) {
        $primes[] = $n;
    }
}

// Twin primes: p and p + 2 are both prime (bonus).
$twin = [];
foreach ($primes as $p) {
    if (isPrime($p + 2) && $p + 2 <= 100) {
        $twin[$p] = true;
        $twin[$p + 2] = true;
    }
}
$columns = 5;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prime Numbers</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; }
        td { border: 1px solid #999; padding: 10px 16px; text-align: center; }
        td.twin { background: #fadbd8; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Prime numbers from 1 to 100</h1>
    <table>
        <?php foreach (array_chunk($primes, $columns) as $rowItems): ?>
            <tr>
                <?php foreach ($rowItems as $p): ?>
                    <td class="<?= isset($twin[$p]) ? "twin" : "" ?>"><?= $p ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
    <p>Total: <strong><?= count($primes) ?></strong> primes. Pink cells are twin primes.</p>
</body>
</html>
