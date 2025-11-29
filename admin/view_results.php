<?php
session_start();
include "../database.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

$query = "SELECT results.id, students.name, students.roll, students.course, 
                 results.score, results.taken_at
          FROM results
          INNER JOIN students ON results.student_id = students.id
          ORDER BY results.taken_at DESC";
$data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Results</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="page-wrap">

    <div class="card" style="max-width:1000px; grid-template-columns:1fr; padding:36px;">

        <h2 style="text-align:center; margin-bottom:10px; color:#fff;">
            📊 All Student Results
        </h2>

        <p style="text-align:center; color:var(--muted); margin-bottom:20px;">
            View performance reports of all students
        </p>


        <div class="table-wrap">
            <table class="admin-table">

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Roll</th>
                    <th>Course</th>
                    <th>Score</th>
                    <th>Date</th>
                </tr>

                <?php while ($r = mysqli_fetch_assoc($data)): ?>

                    <?php
                    // Score styling logic
                    $scoreClass = "score-medium";
                    if ($r["score"] >= 8) $scoreClass = "score-good";
                    else if ($r["score"] <= 3) $scoreClass = "score-bad";
                    ?>

                    <tr>
                        <td><?= $r["id"] ?></td>
                        <td><?= htmlspecialchars($r["name"]) ?></td>
                        <td><?= $r["roll"] ?></td>
                        <td><?= $r["course"] ?></td>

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
