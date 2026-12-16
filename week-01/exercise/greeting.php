<?php
// INS3064 - Week 01 - Exercise C (bonus): greeting.php
date_default_timezone_set("Asia/Ho_Chi_Minh"); // use Vietnam time for date() calls
// date("G") returns the hour in 24-hour format without leading zeros (0-23).
$hour = (int) date("G");

if ($hour >= 5 && $hour < 12) {
    $greeting = "Good morning";
    $color = "#ffe7a3";
    $icon = "&#9728;&#65039;";
} elseif ($hour >= 12 && $hour < 17) {
    $greeting = "Good afternoon";
    $color = "#bfe5f7";
    $icon = "&#127780;&#65039;";
} elseif ($hour >= 17 && $hour < 21) {
    $greeting = "Good evening";
    $color = "#ffc9b8";
    $icon = "&#127751;";
} else {
    $greeting = "Good night";
    $color = "#b9c4e8";
    $icon = "&#127769;";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Greeting</title>
    <style>
        * { box-sizing: border-box; }
        html { min-height: 100%; background: <?= $color ?>; transition: background .5s; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
               font-family: "Segoe UI", system-ui, Arial, sans-serif; color: #12344d; }
        .card { background: rgba(255, 255, 255, .85); padding: 48px 64px; border-radius: 24px; text-align: center;
                box-shadow: 0 16px 50px rgba(11, 92, 142, .22); }
        .icon { font-size: 72px; line-height: 1; }
        h1 { font-size: 44px; margin: 12px 0 6px; color: #0b5c8e; }
        p { margin: 0; font-size: 18px; color: #3d6a86; }
        .hour { display: inline-block; margin-top: 18px; padding: 6px 18px; border-radius: 999px;
                background: #0b5c8e; color: #fff; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><?= $icon ?></div>
        <h1><?= $greeting ?>!</h1>
        <p>Have a wonderful time.</p>
        <span class="hour">The current hour is <?= $hour ?>:00</span>
    </div>
</body>
</html>
