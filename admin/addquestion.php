<?php
session_start();
include "../database.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $q = mysqli_real_escape_string($conn, $_POST["question"]);
    $a = mysqli_real_escape_string($conn, $_POST["option_a"]);
    $b = mysqli_real_escape_string($conn, $_POST["option_b"]);
    $c = mysqli_real_escape_string($conn, $_POST["option_c"]);
    $d = mysqli_real_escape_string($conn, $_POST["option_d"]);
    $correct = $_POST["correct"];

    $sql = "INSERT INTO questions (question, option_a, option_b, option_c, option_d, correct_option)
            VALUES ('$q', '$a', '$b', '$c', '$d', '$correct')";

    if (mysqli_query($conn, $sql)) {
        $success = "Question added successfully!";
    } else {
        $error = "Failed to add question!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Question</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="page-wrap">

    <div class="card" style="max-width:900px; grid-template-columns:1fr; padding:36px;">

        <h2 style="text-align:center; margin-bottom:10px; color:#fff;">
            ➕ Add New Question
        </h2>

        <p style="text-align:center; color:var(--muted); margin-bottom:20px;">
            Create a new multiple-choice question
        </p>

        <!-- Success / Error message -->
        <?php if ($success): ?>
            <div style="background:rgba(0,255,140,0.08); color:#7CFFBA; padding:12px; border-radius:8px; border:1px solid rgba(0,255,140,0.3); margin-bottom:16px;">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div style="background:rgba(255,0,0,0.1); color:#FF9E9E; padding:12px; border-radius:8px; border:1px solid rgba(255,0,0,0.3); margin-bottom:16px;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Add Question Form -->
        <form action="" method="post">

            <!-- Question textarea -->
            <label class="textarea-label">Question</label>
            <textarea class="textarea" name="question" required></textarea>

            <!-- Options Grid -->
            <div class="option-grid" style="margin-top:20px;">

                <div>
                    <label class="textarea-label">Option A</label>
                    <input class="input" type="text" name="option_a" placeholder=" " required>
                </div>

                <div>
                    <label class="textarea-label">Option B</label>
                    <input class="input" type="text" name="option_b" placeholder=" " required>
                </div>

                <div>
                    <label class="textarea-label">Option C</label>
                    <input class="input" type="text" name="option_c" placeholder=" " required>
                </div>

                <div>
                    <label class="textarea-label">Option D</label>
                    <input class="input" type="text" name="option_d" placeholder=" " required>
                </div>

            </div>

            <!-- Correct Option -->
            <label class="textarea-label" style="margin-top:20px;">Correct Answer</label>
            <select name="correct" class="select-box" required>
                <option value="" disabled selected>Select correct option</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select>

            <!-- Submit button -->
            <button class="btn" type="submit" style="margin-top:20px;">
                Add Question
            </button>

        </form>

        <div style="text-align:center; margin-top:20px;">
            <a href="dashboard.php" class="btn" style="max-width:200px;">← Back to Dashboard</a>
        </div>

    </div>

</div>

</body>
</html>
