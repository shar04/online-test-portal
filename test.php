<?php
session_start();
include "database.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

// Get all questions
$sql = "SELECT * FROM questions";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Test</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js" defer></script>

    <script>
    let timeLeft = 60; // 60 seconds total OR set your own
    function startTimer() {
        let bar = document.getElementById("timerFill");
        let label = document.getElementById("timerText");

        let totalTime = timeLeft;

        let countdown = setInterval(() => {
            timeLeft--;
            label.innerText = timeLeft + "s left";

            // Update bar width
            let percent = (timeLeft / totalTime) * 100;
            bar.style.width = percent + "%";

            if (timeLeft <= 0) {
                clearInterval(countdown);
                document.getElementById("testForm").submit();
            }
        }, 1000);
    }

    window.onload = startTimer;
    </script>

</head>
<body>

<div class="page-wrap">
    <div class="card" style="max-width:900px; grid-template-columns:1fr; padding:36px;">

        <h2 style="text-align:center; margin-bottom:18px; color:#fff;">📝 Online Test</h2>

        <!-- Timer -->
        <div id="timerText" style="text-align:center; margin-bottom:12px; color:var(--muted);">
            Starting...
        </div>

        <div class="timer-box">
            <div class="timer-fill" id="timerFill"></div>
        </div>

        <!-- Questions Form -->
        <form id="testForm" action="submit_test.php" method="post">

            <?php while ($q = mysqli_fetch_assoc($result)): ?>
                <div style="margin-bottom:32px;">
                    <div class="question-title">
                        <?= $q["id"] ?>. <?= htmlspecialchars($q["question"]) ?>
                    </div>

                    <label class="option-card">
                        <input type="radio" name="answer[<?= $q['id'] ?>]" value="A">
                        A) <?= htmlspecialchars($q["option_a"]) ?>
                    </label>

                    <label class="option-card">
                        <input type="radio" name="answer[<?= $q['id'] ?>]" value="B">
                        B) <?= htmlspecialchars($q["option_b"]) ?>
                    </label>

                    <label class="option-card">
                        <input type="radio" name="answer[<?= $q['id'] ?>]" value="C">
                        C) <?= htmlspecialchars($q["option_c"]) ?>
                    </label>

                    <label class="option-card">
                        <input type="radio" name="answer[<?= $q['id'] ?>]" value="D">
                        D) <?= htmlspecialchars($q["option_d"]) ?>
                    </label>
                </div>
            <?php endwhile; ?>

            <button class="btn" style="margin-top:10px;" type="submit">Submit Test</button>
        </form>

    </div>
</div>

</body>
</html>
