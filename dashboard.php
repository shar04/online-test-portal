<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION["student_name"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js" defer></script>
</head>
<body>

<div class="page-wrap">

    <!-- Dashboard Card -->
    <div class="card" style="max-width:900px; grid-template-columns:1fr; padding:36px;">

        <div style="text-align:center; margin-bottom:30px;">
            <h1 style="font-size:26px; font-weight:700; color:#fff;">
                Welcome, <?= htmlspecialchars($name) ?> 👋
            </h1>
            <p style="color:var(--muted); font-size:14px;">
                Here you can take tests, check results & view your performance.
            </p>
        </div>

        <!-- Buttons Section -->
        <div style="
            display:grid;
            grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
            gap:20px;
            padding:10px;
        ">

            <a href="test.php" class="btn" style="text-align:center;">
                Start New Test
            </a>

            <a href="student_results.php" class="btn" style="text-align:center;">
                View My Results
            </a>

            <a href="logout.php" class="btn" 
               style="text-align:center; background:linear-gradient(90deg, #ff4d4d, #ff0066); color:#fff;">
               Logout
            </a>

        </div>

        <div style="margin-top:30px; text-align:center; color:var(--muted); font-size:13px;">
            🔒 Secure • Fast • Mobile-friendly
        </div>

    </div>
</div>

</body>
</html>
