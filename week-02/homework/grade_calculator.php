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
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #2c3e50; color: #fff; }
        .grade { color: #fff; font-weight: bold; }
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
