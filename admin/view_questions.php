<?php
session_start();
include "../database.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

$sql = "SELECT * FROM questions ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Questions</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="page-wrap">
    <div class="card" style="max-width:1000px; grid-template-columns:1fr; padding:36px;">

        <h2 style="text-align:center; margin-bottom:20px; color:#fff;">
            📘 Question Bank
        </h2>

        <p style="text-align:center; color:var(--muted); margin-bottom:20px;">
            Manage, update or delete questions
        </p>

        <div class="table-wrap">
            <table class="admin-table">
                <tr>
                    <th>ID</th>
                    <th>Question</th>
                    <th>Options</th>
                    <th>Correct</th>
                    <th>Actions</th>
                </tr>

                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row["id"] ?></td>

                        <td><?= htmlspecialchars($row["question"]) ?></td>

                        <td>
                            A: <?= htmlspecialchars($row["option_a"]) ?><br>
                            B: <?= htmlspecialchars($row["option_b"]) ?><br>
                            C: <?= htmlspecialchars($row["option_c"]) ?><br>
                            D: <?= htmlspecialchars($row["option_d"]) ?>
                        </td>

                        <td style="font-weight:700; color:#00d4ff;">
                            <?= $row["correct_option"] ?>
                        </td>

                        <td>
                            <a href="edit_question.php?id=<?= $row['id'] ?>" class="action-btn btn-edit">
                                ✏ Edit
                            </a>
                            <a href="delete_question.php?id=<?= $row['id'] ?>" 
                               class="action-btn btn-delete"
                               onclick="return confirm('Are you sure you want to delete this question?');">
                                🗑 Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

            </table>
        </div>

        <div style="text-align:center; margin-top:20px;">
            <a href="dashboard.php" class="btn" style="max-width:220px;">
                ← Back to Dashboard
            </a>
        </div>

    </div>
</div>

</body>
</html>
