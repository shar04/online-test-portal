<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

$username = $_SESSION["admin_username"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="../assets/script.js" defer></script>
</head>
<body>

<div class="page-wrap">

    <div class="card" style="max-width:900px; grid-template-columns:1fr; padding:36px;">

        <!-- Admin Header -->
        <div style="text-align:center; margin-bottom:30px;">
            <h1 style="font-size:26px; font-weight:700; color:#fff;">
                Welcome Admin, <?= htmlspecialchars($username) ?> ⚡
            </h1>
            <p style="color:var(--muted); font-size:14px;">
                Manage questions, view results & control the entire test system.
            </p>
        </div>

        <!-- Buttons / Admin Controls -->
        <div style="
            display:grid;
            grid-template-columns: repeat(auto-fit, minmax(230px,1fr));
            gap:22px;
            padding:10px;
        ">

            <a href="addquestion.php" class="btn" style="text-align:center;">
                ➕ Add Questions
            </a>

            <a href="view_questions.php" class="btn" style="text-align:center;">
                📘 View Questions
            </a>

            <a href="view_results.php" class="btn" style="text-align:center;">
                📊 View Results
            </a>

            <a href="logout.php" class="btn" 
               style="text-align:center; background:linear-gradient(90deg,#ff4d4d,#ff0066); color:#fff;">
               🚪 Logout
            </a>

        </div>

        <!-- Bottom Note -->
        <div style="margin-top:30px; text-align:center; color:var(--muted); font-size:13px;">
            🔐 Admin Control Panel • Secure Access Only
        </div>

    </div>

</div>

</body>
</html>
