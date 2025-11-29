<?php
session_start();
include "../database.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

// If no ID passed
if (!isset($_GET["id"])) {
    header("Location: view_questions.php");
    exit;
}

$id = $_GET["id"];

// Fetch the question details
$sql = "SELECT * FROM questions WHERE id='$id'";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) != 1) {
    echo "<script>alert('Question not found'); window.location='view_questions.php';</script>";
    exit;
}

$q = mysqli_fetch_assoc($res);

$success = "";
$error = "";

// If update is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $question = mysqli_real_escape_string($conn, $_POST["question"]);
    $a = mysqli_real_escape_string($conn, $_POST["option_a"]);
    $b = mysqli_real_escape_string($conn, $_POST["option_b"]);
    $c = mysqli_real_escape_string($conn, $_POST["option_c"]);
    $d = mysqli_real_escape_string($conn, $_POST["option_d"]);
    $correct = $_POST["correct"];

    $update = "UPDATE questions 
               SET question='$question', option_a='$a', option_b='$b', 
                   option_c='$c', option_d='$d', correct_option='$correct'
               WHERE id='$id'";

    if (mysqli_query($conn, $update)) {
        $success = "Question updated successfully!";
    } else {
        $error = "Failed to update question.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Question</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="page-wrap">

    <div class="card" style="max-width:900px; grid-template-columns:1fr; padding:36px;">

        <h2 style="text-align:center; margin-bottom:10px; color:#fff;">
            ✏ Edit Question #<?= $id ?>
        </h2>

        <p style="text-align:center; color:var(--muted); margin-bottom:20px;">
            Make changes and save the updated question
        </p>

        <!-- Messages -->
        <?php if ($success): ?>
            <div style="background:rgba(0,255,140,0.1); color:#7CFFBA; padding:12px; border-radius:8px; border:1px solid rgba(0,255,140,0.3); margin-bottom:16px;">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div style="background:rgba(255,0,0,0.15); color:#FF9E9E; padding:12px; border-radius:8px; border:1px solid rgba(255,0,0,0.3); margin-bottom:16px;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="" method="post">

            <!-- Question -->
            <label class="textarea-label">Question</label>
            <textarea class="textarea" name="question" required><?= htmlspecialchars($q["question"]) ?></textarea>

            <!-- Options -->
            <div class="option-grid" style="margin-top:20px;">

                <div>
                    <label class="textarea-label">Option A</label>
                    <input class="input" type="text" name="option_a" value="<?= htmlspecialchars($q["option_a"]) ?>" required>
                </div>

                <div>
                    <label class="textarea-label">Option B</label>
                    <input class="input" type="text" name="option_b" value="<?= htmlspecialchars($q["option_b"]) ?>" required>
                </div>

                <div>
                    <label class="textarea-label">Option C</label>
                    <input class="input" type="text" name="option_c" value="<?= htmlspecialchars($q["option_c"]) ?>" required>
                </div>

                <div>
                    <label class="textarea-label">Option D</label>
                    <input class="input" type="text" name="option_d" value="<?= htmlspecialchars($q["option_d"]) ?>" required>
                </div>

            </div>

            <!-- Correct option -->
            <label class="textarea-label" style="margin-top:20px;">Correct Answer</label>
            <select name="correct" class="select-box" required>
                <option value="A" <?= $q["correct_option"]=="A"?"selected":"" ?>>A</option>
                <option value="B" <?= $q["correct_option"]=="B"?"selected":"" ?>>B</option>
                <option value="C" <?= $q["correct_option"]=="C"?"selected":"" ?>>C</option>
                <option value="D" <?= $q["correct_option"]=="D"?"selected":"" ?>>D</option>
            </select>

            <button class="btn" type="submit" style="margin-top:20px;">
                Update Question
            </button>

        </form>

        <div style="text-align:center; margin-top:20px;">
            <a href="view_questions.php" class="btn" style="max-width:220px;">← Back to Questions</a>
        </div>

    </div>

</div>

</body>
</html>
