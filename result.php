<?php
session_start();
include "database.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

// Score comes from submit_test.php
if (!isset($_SESSION["latest_score"])) {
    header("Location: dashboard.php");
    exit;
}

$score = $_SESSION["latest_score"];
unset($_SESSION["latest_score"]); // Clear after showing
$name = $_SESSION["student_name"];

// Score color
$class = "score-medium";
if ($score >= 8) $class = "score-good";
else if ($score <= 3) $class = "score-bad";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Score</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="page-wrap">

    <div class="card" style="max-width:600px; grid-template-columns:1fr; padding:40px;">

        <h2 style="text-align:center; color:#fff; margin-bottom:12px;">
            🎉 Test Completed!
        </h2>

        <p style="text-align:center; color:var(--muted); margin-bottom:24px;">
            Great job, <?= htmlspecialchars($name) ?>!
        </p>

        <!-- Animated Score Circle -->
        <div class="score-circle <?= $class ?>">
            <?= $score ?>
        </div>

        <div class="result-label">
            Your Final Score (out of 10)
        </div>

        <div style="text-align:center; margin-top:20px;">
            <a href="student_results.php" class="btn" style="max-width:220px; margin-bottom:12px;">
                📘 View My Results
            </a>

            <a href="dashboard.php" class="btn" style="max-width:220px;">
                🏠 Back to Dashboard
            </a>
        </div>

    </div>

</div>

</body>
</html>
