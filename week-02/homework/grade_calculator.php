<?php
/*
 * INS3064 - Week 02 - Homework 02: grade_calculator.php
 * Name: Do To Uyen | Student ID: 23070507
 *
 * Edge cases covered by the data below:
 *   - Chi:  all scores identical (average = highest = lowest)
 *   - Dung: contains a zero score
 *   - Em:   contains a perfect 100
 */

$students = [
    ["name" => "An",   "scores" => [85, 90, 78, 92]],
    ["name" => "Binh", "scores" => [70, 65, 80, 75]],
    ["name" => "Chi",  "scores" => [80, 80, 80, 80]],  // identical scores
    ["name" => "Dung", "scores" => [0, 55, 60, 48]],   // contains a zero
    ["name" => "Em",   "scores" => [100, 100, 95, 100]], // contains a 100
];

// Average of an array of scores, rounded to 1 decimal.
function averageScore(array $scores): float
{
    return round(array_sum($scores) / count($scores), 1);
}

// Convert an average into a letter grade.
function letterGrade(float $avg): string
{
    if ($avg >= 90) return "A";
    if ($avg >= 80) return "B";
    if ($avg >= 70) return "C";
    if ($avg >= 60) return "D";
    return "F";
}

// Add computed fields to every student.
foreach ($students as &$s) {
    $s["average"] = averageScore($s["scores"]);
    $s["highest"] = max($s["scores"]);
    $s["lowest"]  = min($s["scores"]);
    $s["grade"]   = letterGrade($s["average"]);
}
unset($s);

// Sort by average, highest first.
usort($students, fn($a, $b) => $b["average"] <=> $a["average"]);

$colors = ["A" => "#27ae60", "B" => "#2980b9", "C" => "#f39c12", "D" => "#e67e22", "F" => "#c0392b"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Grade Calculator</title>
    <style>
        :root { --ocean: #0b5c8e; --ocean2: #1ca3c7; --ink: #12344d; --line: #cfe6f2; }
        * { box-sizing: border-box; }
        html { background: linear-gradient(160deg, #d6eefa 0%, #eaf4fb 45%, #c4e6f5 100%); min-height: 100%; }
        body { font-family: "Segoe UI", system-ui, Arial, sans-serif; color: var(--ink); line-height: 1.5;
               max-width: 600px; margin: 40px auto; padding: 28px 32px 32px; background: #fff;
               border-radius: 18px; border-top: 6px solid var(--ocean2);
               box-shadow: 0 12px 40px rgba(11, 92, 142, .18); }
        h1 { color: var(--ocean); font-size: 28px; margin: 0 0 18px; letter-spacing: -.3px; }
        h2 { color: var(--ocean); font-size: 20px; margin: 26px 0 10px; }
        p { margin: 8px 0; }
        a { color: var(--ocean2); font-weight: 600; }
        label { display: block; margin-top: 14px; font-weight: 600; font-size: 14px; }
        input[type=text], input[type=password], input[type=number], select, textarea {
            width: 100%; padding: 11px 14px; margin-top: 6px; border: 1.5px solid var(--line);
            border-radius: 10px; background: #f6fbfe; font: inherit; color: var(--ink);
            transition: border-color .2s, box-shadow .2s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--ocean2);
            box-shadow: 0 0 0 4px rgba(28, 163, 199, .18); background: #fff; }
        input[type=radio], input[type=checkbox] { accent-color: var(--ocean2); width: 16px; height: 16px; margin-right: 6px; }
        button { margin-top: 18px; padding: 11px 26px; border: 0; border-radius: 10px; cursor: pointer;
                 color: #fff; font: inherit; font-weight: 600; background: linear-gradient(135deg, var(--ocean), var(--ocean2));
                 box-shadow: 0 6px 16px rgba(11, 92, 142, .28); transition: transform .15s, box-shadow .15s; }
        button:hover:not([disabled]) { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(11, 92, 142, .35); }
        button[disabled], input[disabled] { opacity: .5; cursor: not-allowed; }
        .err { display: block; margin-top: 4px; color: #c0392b; font-size: 13px; }
        .error, .box-err { background: #fdecea; border: 1px solid #f5b7b1; color: #922b21; padding: 12px 16px;
                           border-radius: 10px; margin: 14px 0; }
        .result, .box-ok, .ok, .thanks { background: #e6f7ef; border: 1px solid #a9dfc0; color: #1d6b43;
                           padding: 12px 16px; border-radius: 10px; margin: 14px 0; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 14px;
                border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
        th, td { padding: 10px 12px; text-align: center; border-bottom: 1px solid #e3f1f8; }
        th { background: linear-gradient(135deg, var(--ocean), var(--ocean2)); color: #fff; font-weight: 600; }
        tr:last-child td, tr:last-child th { border-bottom: 0; }
        tr:nth-child(even) td { background: #f6fbfe; }
        body { max-width: 900px; }
        .grade { color: #fff; font-weight: 700; font-size: 16px; }
        td:nth-child(2) { font-weight: 600; text-align: left; }
    </style>
</head>
<body>
    <h1>Student Grade Report</h1>
    <table>
        <tr>
            <th>Rank</th><th>Name</th><th>Scores</th><th>Average</th>
            <th>Highest</th><th>Lowest</th><th>Grade</th>
        </tr>
        <?php foreach ($students as $i => $s): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($s["name"]) ?></td>
                <td><?= implode(", ", $s["scores"]) ?></td>
                <td><?= number_format($s["average"], 1) ?></td>
                <td><?= $s["highest"] ?></td>
                <td><?= $s["lowest"] ?></td>
                <td class="grade" style="background: <?= $colors[$s["grade"]] ?>"><?= $s["grade"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
