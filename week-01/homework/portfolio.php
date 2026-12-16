<?php
/*
 * INS3064 - Week 01 - Homework 01: portfolio.php
 * Name: Do To Uyen
 * Student ID: 23070507
 */

$name      = "Do To Uyen";
$studentId = "23070507";
$bio       = "I am an Information Systems student at VNU International School. "
           . "I enjoy building small web projects with PHP and MySQL. "
           . "I want to become a full-stack web developer.";

$education = [
    ["school" => "VNU International School", "detail" => "B.Sc. in Information Systems", "years" => "2023 - present"],
    ["school" => "High School",               "detail" => "Natural Sciences track",       "years" => "2020 - 2023"],
];

$skills = [
    "PHP"        => 70,
    "MySQL"      => 65,
    "HTML & CSS" => 80,
    "Git"        => 60,
];

$hobbies = ["Reading", "Listening to music", "Travelling"];

// Interpolation and concatenation are both used on this page.
$title       = "Portfolio of $name";
$lastUpdated = date('d M Y, H:i');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #eef1f5; color: #2c3e50; }
        header { background: #2c3e50; color: #fff; text-align: center; padding: 40px 20px; }
        .photo { width: 120px; height: 120px; border-radius: 50%; background: #95a5a6;
                 margin: 0 auto 16px; display: flex; align-items: center; justify-content: center;
                 font-size: 14px; }
        main { max-width: 760px; margin: 24px auto; padding: 0 16px; }
        section { background: #fff; padding: 20px 24px; border-radius: 8px; margin-bottom: 16px;
                  box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        h2 { margin-top: 0; border-bottom: 2px solid #3498db; padding-bottom: 6px; }
        .bar { background: #dfe6e9; border-radius: 4px; height: 12px; }
        .bar span { display: block; height: 100%; background: #3498db; border-radius: 4px; }
        footer { text-align: center; color: #7f8c8d; padding: 16px; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <div class="photo">Photo</div>
        <h1><?= $name ?></h1>
        <p>Student ID: <?= $studentId ?></p>
    </header>
    <main>
        <section>
            <h2>About me</h2>
            <p><?= $bio ?></p>
        </section>

        <section>
            <h2>Education</h2>
            <?php foreach ($education as $item): ?>
                <p><strong><?= $item["school"] ?></strong><br>
                   <?= $item["detail"] . " (" . $item["years"] . ")" ?></p>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Skills</h2>
            <?php foreach ($skills as $skill => $level): ?>
                <p><?= $skill ?> - <?= $level ?>%</p>
                <div class="bar"><span style="width: <?= $level ?>%"></span></div>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Hobbies</h2>
            <ul>
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?= $hobby ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
    <footer>Last updated: <?= $lastUpdated ?></footer>
</body>
</html>
