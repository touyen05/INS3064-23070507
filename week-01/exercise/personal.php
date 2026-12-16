<?php
// INS3064 - Week 01 - Exercise B: personal.php
// Variables used on the page.
$name    = "Do To Uyen";
$age     = 22;
$hobbies = ["Listening to music", "Watching movies", "Playing badminton"];
$today   = date("l, d F Y"); // e.g. Wednesday, 16 December 2026
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eaf4fb; margin: 0; padding: 40px; }
        .card { max-width: 480px; margin: auto; background: #fff; padding: 24px 32px;
                border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        h1 { color: #0b5c8e; margin-top: 0; }
        li { margin: 4px 0; }
        .date { color: #7f8c8d; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>My Personal Info</h1>
        <p><strong>Name:</strong> <?= $name ?></p>
        <p><strong>Age:</strong> <?= $age ?></p>
        <p><strong>Hobbies:</strong></p>
        <ul>
            <?php foreach ($hobbies as $hobby): ?>
                <li><?= $hobby ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="date">Today is <?= $today ?></p>
    </div>
</body>
</html>
