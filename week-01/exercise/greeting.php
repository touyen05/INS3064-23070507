<?php
// INS3064 - Week 01 - Exercise C (bonus): greeting.php
// date("G") returns the hour in 24-hour format without leading zeros (0-23).
$hour = (int) date("G");

if ($hour >= 5 && $hour < 12) {
    $greeting = "Good morning";
    $color = "#fff3cd";
} elseif ($hour >= 12 && $hour < 17) {
    $greeting = "Good afternoon";
    $color = "#d1ecf1";
} elseif ($hour >= 17 && $hour < 21) {
    $greeting = "Good evening";
    $color = "#f8d7da";
} else {
    $greeting = "Good night";
    $color = "#d6d8db";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Greeting</title>
    <style>
        body { font-family: Arial, sans-serif; background: <?= $color ?>; text-align: center; padding-top: 120px; }
        h1 { font-size: 42px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <h1><?= $greeting ?>!</h1>
    <p>The current hour is <?= $hour ?>:00.</p>
</body>
</html>
