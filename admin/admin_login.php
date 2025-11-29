<?php
session_start();
include "../database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admin WHERE username='$username'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);

        if ($row["password"] === $password) { 
            $_SESSION["admin"] = true;
            $_SESSION["admin_username"] = $row["username"];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Admin not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="page-wrap">

    <div class="card" style="max-width:420px; padding:36px;">

        <div style="text-align:center; margin-bottom:16px;">
            <div style="
                width:70px; 
                height:70px; 
                border-radius:50%;
                background:linear-gradient(135deg,#00d4ff,#7c4dff);
                display:flex; 
                align-items:center; 
                justify-content:center;
                font-size:32px;
                color:#fff;
                margin:0 auto 12px;
                box-shadow:0 8px 24px rgba(0,0,0,0.4);
            ">⚡</div>

            <h2 style="color:#fff; margin-bottom:6px;">Admin Login</h2>
            <p style="color:var(--muted); font-size:14px;">
                Authorized access only
            </p>
        </div>


        <!-- Error Message -->
        <?php if ($error): ?>
            <div style="
                background:rgba(255,0,0,0.12); 
                color:#ff9e9e; 
                border:1px solid rgba(255,0,0,0.3);
                padding:10px; 
                border-radius:8px; 
                margin-bottom:14px;
                text-align:center;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">

            <div class="form-group">
                <label class="input-label">Username</label>
                <input class="input" type="text" name="username" required>
            </div>

            <div class="form-group">
                <label class="input-label">Password</label>
                <input class="input" type="password" name="password" required>
            </div>

            <button class="btn" type="submit" style="margin-top:10px;">
                Login
            </button>

            <div style="text-align:center; margin-top:14px;">
                <a href="../index.php" class="text-link">← Back to Home</a>
            </div>

        </form>
    </div>

</div>

</body>
</html>
