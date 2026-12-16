<?php
/*
 * INS3064 - Week 01 - Homework 01: portfolio.php
 * Name: Do To Uyen
 * Student ID: 23070507
 */

$name      = "Do To Uyen";
$studentId = "23070507";
$email     = "touyen107410@gmail.com";
$bio       = "I am a Management Information Systems student at VNU International School, "
           . "Vietnam National University, Hanoi. "
           . "I want to become a Business Analyst who connects business needs with information systems. "
           . "I am learning PHP and MySQL to understand how web applications work behind the scenes.";

$education = [
    [
        "school" => "VNU International School, Vietnam National University, Hanoi",
        "detail" => "Bachelor in Management Information Systems",
        "years"  => "2023 - present",
    ],
    [
        "school" => "VNU International School - Course INS3064",
        "detail" => "Multimedia Design and Web Development (PHP and MySQL)",
        "years"  => "2026",
    ],
];

$skills = [
    "PHP"        => 60,
    "MySQL"      => 55,
    "HTML & CSS" => 75,
    "Git"        => 50,
];

$hobbies = ["Listening to music", "Watching movies", "Playing badminton"];

// Interpolation and concatenation are both used on this page.
$title       = "Portfolio of $name";
$lastUpdated = date('d M Y, H:i');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #eaf4fb; color: #12344d; }
        header { background: linear-gradient(135deg, #0b5c8e, #1ca3c7); color: #fff;
                 text-align: center; padding: 40px 20px; }
        header a { color: #d9f1fa; }
        .photo { width: 120px; height: 120px; border-radius: 50%; background: #bfe3f2;
                 color: #0b5c8e; margin: 0 auto 16px; display: flex; align-items: center;
                 justify-content: center; font-size: 14px; border: 4px solid #fff; }
        main { max-width: 760px; margin: 24px auto; padding: 0 16px; }
        section { background: #fff; padding: 20px 24px; border-radius: 8px; margin-bottom: 16px;
                  box-shadow: 0 1px 4px rgba(11,92,142,.15); }
        h2 { margin-top: 0; color: #0b5c8e; border-bottom: 2px solid #1ca3c7; padding-bottom: 6px; }
        .bar { background: #d4e9f4; border-radius: 4px; height: 12px; }
        .bar span { display: block; height: 100%; background: linear-gradient(90deg, #1ca3c7, #0b5c8e);
                    border-radius: 4px; }
        footer { text-align: center; color: #5b7c93; padding: 16px; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <div class="photo">Photo</div>
        <h1><?= htmlspecialchars($name) ?></h1>
        <p>Student ID: <?= $studentId ?></p>
        <p>Email: <a href="mailto:<?= $email ?>"><?= $email ?></a></p>
    </header>
    <main>
        <section>
            <h2>About me</h2>
            <p><?= htmlspecialchars($bio) ?></p>
        </section>

        <section>
            <h2>Education</h2>
            <?php foreach ($education as $item): ?>
                <p><strong><?= htmlspecialchars($item["school"]) ?></strong><br>
                   <?= htmlspecialchars($item["detail"] . " (" . $item["years"] . ")") ?></p>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Skills</h2>
            <?php foreach ($skills as $skill => $level): ?>
                <p><?= htmlspecialchars($skill) ?> - <?= $level ?>%</p>
                <div class="bar"><span style="width: <?= $level ?>%"></span></div>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Hobbies</h2>
            <ul>
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?= htmlspecialchars($hobby) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
    <footer>Last updated: <?= $lastUpdated ?></footer>
</body>
</html>
