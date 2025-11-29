<?php
session_start();
include "database.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION["student_id"];
$sql = "SELECT * FROM results WHERE student_id='$id' ORDER BY taken_at DESC";
$result = mysqli_query($conn, $sql);
$name = $_SESSION["student_name"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="page-wrap">

    <div class="card" style="max-width:1000px; grid-template-columns:1fr; padding:36px;">

        <h2 style="text-align:center; margin-bottom:10px; color:#fff;">
            📘 <?= htmlspecialchars($name) ?>'s Results
        </h2>

        <p style="text-align:center; color:var(--muted); margin-bottom:20px;">
            View your performance history
        </p>


        <div class="table-wrap">
            <table class="admin-table">

                <tr>
                    <th>Test ID</th>
                    <th>Score</th>
                    <th>Date</th>
                </tr>

                <?php while ($r = mysqli_fetch_assoc($result)): ?>

                    <?php
                    // Score color
                    $scoreClass = "score-medium";
                    if ($r["score"] >= 8) $scoreClass = "score-good";
                    else if ($r["score"] <= 3) $scoreClass = "score-bad";
                    ?>

                    <tr>
                        <td><?= $r["id"] ?></td>

                        <td>
                            <span class="score-badge <?= $scoreClass ?>">
                                <?= $r["score"] ?>
                            </span>
                        </td>

                        <td><?= $r["taken_at"] ?></td>
                    </tr>

                <?php endwhile; ?>

            </table>
        </div>

        <div style="text-align:center; margin-top:22px;">
            <a href="dashboard.php" class="btn" style="max-width:200px;">← Back to Dashboard</a>
        </div>

    </div>

</div>

</body>
</html>
