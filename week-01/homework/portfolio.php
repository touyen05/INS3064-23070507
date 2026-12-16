<?php
/*
 * INS3064 - Week 01 - Homework 01: portfolio.php
 * Name: Do To Uyen
 * Student ID: 23070507
 *
 * One file, two pages:  portfolio.php (Home)  and  portfolio.php?page=resume (Resume)
 */

date_default_timezone_set("Asia/Ho_Chi_Minh"); // use Vietnam time for date() calls

$name      = "Do To Uyen";
$studentId = "23070507";
$email     = "touyen107410@gmail.com";
$tagline   = "Business Analyst in training";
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

$hobbies = [
    ["icon" => "&#127911;", "label" => "Listening to music"],
    ["icon" => "&#127916;", "label" => "Watching movies"],
    ["icon" => "&#127992;", "label" => "Playing badminton"],
];

// Which page to show: home (default) or resume
$page = (isset($_GET["page"]) && $_GET["page"] === "resume") ? "resume" : "home";

// Interpolation and concatenation are both used on this page.
$title       = "Portfolio of $name";
$initials    = "DU";
$lastUpdated = date('d M Y, H:i');
$pageTitle   = $title . " | " . ($page === "resume" ? "Resume" : "Home");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <style>
        :root { --ink: #0f2f4a; --blue: #2f7fa6; --blue2: #5aa9cc; --pale: #dcedf7; --muted: #5d7689; --line: #d3e4ef;
                --serif: "Cormorant Garamond", "Palatino Linotype", Palatino, "Book Antiqua", Georgia, serif; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; color: var(--ink); line-height: 1.7; font-family: "Segoe UI", system-ui, Arial, sans-serif;
               background: radial-gradient(circle at 12% 8%, #e3f1fa 0%, transparent 45%),
                           radial-gradient(circle at 95% 60%, #d7ebf6 0%, transparent 40%), #f6fbfe; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1080px; margin: 0 auto; padding: 0 28px; }

        /* ---------- Navigation ---------- */
        nav { display: flex; align-items: center; justify-content: space-between; padding: 26px 0; }
        .logo { font-family: var(--serif); font-size: 34px; font-weight: 600; letter-spacing: -.5px; }
        .menu { display: flex; align-items: center; gap: 34px; font-size: 15px; }
        .menu a.nl { padding: 4px 0; border-bottom: 2px solid transparent; transition: border-color .2s, color .2s; }
        .menu a.nl:hover { color: var(--blue); }
        .menu a.nl.active { border-color: var(--blue2); color: var(--blue); }
        .menu a.contact { padding: 9px 26px; border: 1.5px solid var(--blue); border-radius: 12px; color: var(--ink); transition: all .2s; }
        .menu a.contact:hover { background: var(--blue); color: #fff; }

        .fade { animation: fade .8s ease-out both; }
        @keyframes fade { from { opacity: 0; transform: translateY(14px); } }

        .eyebrow { display: flex; align-items: center; gap: 14px; letter-spacing: 5px; font-size: 13px; color: var(--blue); text-transform: uppercase; }
        .eyebrow::after { content: ""; width: 70px; height: 1px; background: var(--blue); }
        .serif { font-family: var(--serif); }
        .section-title { font-family: var(--serif); font-style: italic; font-weight: 500; font-size: 40px; margin: 0 0 16px;
                         display: flex; align-items: center; gap: 18px; line-height: 1.1; }
        .section-title::after { content: ""; width: 54px; height: 1px; background: var(--blue); }

        /* ---------- Page 1: Home ---------- */
        .hero { display: grid; grid-template-columns: 1fr 1.05fr; gap: 56px; align-items: center; padding: 22px 0 50px; }
        .hero h1 { font-family: var(--serif); font-weight: 500; font-size: 84px; line-height: 1; letter-spacing: -2px; margin: 22px 0 8px; }
        .hero h1 em { color: var(--blue); font-weight: 500; }
        .role { font-family: var(--serif); font-style: italic; font-size: 36px; margin: 0 0 16px; }
        .lead { color: var(--muted); font-size: 18px; max-width: 460px; margin: 0; }
        .cta { display: flex; align-items: center; gap: 30px; margin-top: 32px; flex-wrap: wrap; }
        .btn { display: inline-flex; align-items: center; gap: 12px; padding: 15px 30px; border-radius: 12px; color: #fff; font-size: 16px;
               background: linear-gradient(135deg, #3a86ac, #5aa9cc); box-shadow: 0 12px 26px rgba(47, 127, 166, .28); transition: transform .2s; }
        .btn:hover { transform: translateY(-3px); }
        .mail { border-bottom: 1px solid var(--ink); }

        .scene { position: relative; border-radius: 28px; overflow: hidden; box-shadow: 0 24px 50px rgba(47, 127, 166, .22); aspect-ratio: 8 / 9; max-width: 400px; width: 100%; justify-self: end; border: 6px solid #fff; }
        .scene .photo { display: block; width: 100%; height: 100%; object-fit: cover; }
        .idcard { position: absolute; left: 14px; right: 14px; bottom: 14px; display: flex; align-items: center; gap: 16px; padding: 12px 22px 12px 14px;
                  border-radius: 16px; background: rgba(255, 255, 255, .82); backdrop-filter: blur(10px); font-size: 15px; color: var(--muted); }
        .idcard .badge { width: 44px; height: 44px; border-radius: 50%; border: 1.5px solid var(--blue); color: var(--blue);
                         display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .idcard .bar { width: 1px; height: 30px; background: var(--line); }

        .about { display: grid; grid-template-columns: 1fr 1fr; border-top: 1px solid var(--line); padding: 44px 0; }
        .about > div:first-child { padding-right: 50px; border-right: 1px solid var(--line); }
        .about > div:last-child { padding-left: 50px; }
        .about p { margin: 0; font-size: 17px; }
        .about .cap { color: var(--muted); }

        .hobbies { display: flex; align-items: center; gap: 30px; border-top: 1px solid var(--line); padding: 34px 0; flex-wrap: wrap; }
        .hobbies .section-title { margin: 0; font-size: 32px; white-space: nowrap; }
        .hlist { display: flex; flex: 1; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
        .hob { display: flex; align-items: center; gap: 12px; padding: 0 8px; font-size: 16px; white-space: nowrap; }
        .hob .ico { width: 46px; height: 46px; border-radius: 50%; background: var(--pale); display: flex; align-items: center;
                    justify-content: center; font-size: 22px; transition: transform .25s; }
        .hob:hover .ico { transform: translateY(-4px) scale(1.08); }

        /* ---------- Page 2: Resume ---------- */
        .page-head { padding: 20px 0 30px; }
        .page-head h1 { font-family: var(--serif); font-weight: 500; font-size: 64px; letter-spacing: -1.5px; line-height: 1.05; margin: 20px 0 8px; }
        .page-head h1 em { color: var(--blue); }
        .panel { background: rgba(255, 255, 255, .72); border: 1px solid var(--line); border-radius: 22px; padding: 34px 38px;
                 box-shadow: 0 14px 36px rgba(47, 127, 166, .10); margin-bottom: 26px; }
        .timeline { position: relative; padding-left: 34px; margin-top: 22px; }
        .timeline::before { content: ""; position: absolute; left: 6px; top: 10px; bottom: 10px; width: 1.5px; background: linear-gradient(var(--blue2), var(--line)); }
        .item { position: relative; margin-bottom: 26px; }
        .item:last-child { margin-bottom: 0; }
        .item::before { content: ""; position: absolute; left: -34px; top: 8px; width: 14px; height: 14px; border-radius: 50%; background: #fff; border: 3px solid var(--blue2); }
        .item .years { color: var(--blue); font-weight: 600; font-size: 15px; }
        .item strong { display: block; font-size: 18px; font-weight: 600; }
        .item .detail { color: var(--muted); }
        .skills { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 70px; margin-top: 22px; }
        .skill .row { display: flex; justify-content: space-between; font-size: 16px; margin-bottom: 8px; }
        .skill .row span:last-child { color: var(--muted); }
        .skill { margin-bottom: 22px; }
        .track { height: 10px; border-radius: 999px; background: var(--pale); overflow: hidden; }
        .track span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #3a86ac, #7cc0dd); animation: grow 1.3s ease-out both; }
        @keyframes grow { from { width: 0; } }

        footer { text-align: center; color: var(--muted); font-size: 14px; padding: 26px 16px 40px; border-top: 1px solid var(--line); margin-top: 10px; }
        footer strong { color: var(--blue); font-weight: 600; }

        @media (max-width: 860px) {
            .hero, .about, .skills { grid-template-columns: 1fr; }
            .hero h1 { font-size: 56px; }
            .about > div:first-child { padding-right: 0; border-right: 0; padding-bottom: 28px; }
            .about > div:last-child { padding-left: 0; }
            .menu { gap: 16px; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <nav>
        <a class="logo" href="portfolio.php">uyen.</a>
        <div class="menu">
            <a class="nl <?= $page === 'home' ? 'active' : '' ?>" href="portfolio.php">Home</a>
            <a class="nl <?= $page === 'resume' ? 'active' : '' ?>" href="portfolio.php?page=resume">Resume</a>
            <a class="contact" href="mailto:<?= $email ?>">Contact</a>
        </div>
    </nav>

<?php if ($page === "home"): ?>
    <!-- ============ PAGE 1: HOME ============ -->
    <section class="hero fade">
        <div>
            <div class="eyebrow">Hello, I'm</div>
            <h1>Do To <em>Uyen.</em></h1>
            <p class="role"><?= $tagline ?></p>
            <p class="lead">Management Information Systems student at VNU International School.</p>
            <div class="cta">
                <a class="btn" href="portfolio.php?page=resume">Explore my profile &rarr;</a>
                <a class="mail" href="mailto:<?= $email ?>"><?= $email ?></a>
            </div>
        </div>
        <div class="scene">
            <img class="photo" src="images/avatar.jpg" alt="Portrait of <?= htmlspecialchars($name) ?>">
            <div class="idcard"><span class="badge"><?= $initials ?></span><span class="bar"></span><span>Student ID &middot; <?= $studentId ?></span></div>
        </div>
    </section>

    <section class="about fade">
        <div>
            <h2 class="section-title">About me</h2>
            <p><?= htmlspecialchars($bio) ?></p>
        </div>
        <div>
            <h2 class="section-title">Education</h2>
            <?php foreach ($education as $item): ?>
                <p><strong><?= htmlspecialchars($item["years"]) ?></strong> &middot; <?= htmlspecialchars($item["school"]) ?><br>
                   <span class="cap"><?= htmlspecialchars($item["detail"]) ?></span></p><br>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="hobbies fade">
        <h2 class="section-title">Beyond the screen</h2>
        <div class="hlist">
            <?php foreach ($hobbies as $hobby): ?>
                <div class="hob"><span class="ico"><?= $hobby["icon"] ?></span><?= htmlspecialchars($hobby["label"]) ?></div>
            <?php endforeach; ?>
        </div>
    </section>

<?php else: ?>
    <!-- ============ PAGE 2: RESUME ============ -->
    <div class="page-head fade">
        <div class="eyebrow">Resume</div>
        <h1>Education &amp; <em>skills.</em></h1>
    </div>

    <section class="panel fade">
        <h2 class="section-title">Education</h2>
        <div class="timeline">
            <?php foreach ($education as $item): ?>
                <div class="item">
                    <span class="years"><?= htmlspecialchars($item["years"]) ?></span>
                    <strong><?= htmlspecialchars($item["school"]) ?></strong>
                    <span class="detail"><?= htmlspecialchars($item["detail"]) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel fade">
        <h2 class="section-title">Skills</h2>
        <div class="skills">
            <?php foreach ($skills as $skill => $level): ?>
                <div class="skill">
                    <div class="row"><span><?= htmlspecialchars($skill) ?></span><span><?= $level ?>%</span></div>
                    <div class="track"><span style="width: <?= $level ?>%"></span></div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel fade">
        <h2 class="section-title">Hobbies</h2>
        <div class="hlist" style="justify-content: flex-start; gap: 28px; margin-top: 18px;">
            <?php foreach ($hobbies as $hobby): ?>
                <div class="hob" style="padding: 0;"><span class="ico"><?= $hobby["icon"] ?></span><?= htmlspecialchars($hobby["label"]) ?></div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

    <footer>&copy; 2026 <?= htmlspecialchars($name) ?> &middot; Last updated: <strong><?= $lastUpdated ?></strong></footer>
</div>
</body>
</html>
