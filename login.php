<?php
session_start();
include "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE email='$email'";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) == 1) {
        $user = mysqli_fetch_assoc($res);
        if (password_verify($password, $user['password'])) {
            $_SESSION['student_id'] = $user['id'];
            $_SESSION['student_name'] = $user['name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $err = "Incorrect password.";
        }
    } else {
        $err = "Email not registered.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Student Login - Online Test</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/script.js" defer></script>
</head>

<body>
<div class="page-wrap">
  <div class="card">

    <div class="card-visual">
      <div class="brand">
        <div class="logo">OT</div>
        <div><h3>Online Test Portal</h3></div>
      </div>

      <div style="height:14px"></div>

      <div class="marks">
        <div class="mark-bullet"><div class="dot"></div><div><strong>Secure logins</strong> — hashed passwords & session control</div></div>
        <div class="mark-bullet"><div class="dot"></div><div><strong>Timed tests</strong> — auto-submit when time ends</div></div>
        <div class="mark-bullet"><div class="dot"></div><div><strong>Admin control</strong> — add & manage MCQs</div></div>
      </div>
    </div>

    <div class="form-col">
      <h2>Student Login</h2>
      <p class="sub">Enter your registered email and password to continue.</p>

      <?php if(isset($err)): ?>
      <div style="background:rgba(220,30,50,0.08);color:#ffd8d8;padding:10px;border-radius:8px;margin-bottom:12px;border:1px solid rgba(220,30,50,0.12)">
        <?= htmlspecialchars($err) ?>
      </div>
      <?php endif; ?>

      <form action="login.php" method="post" autocomplete="off">
        <div class="input-group">
          <input class="input" type="email" name="email" placeholder=" " required>
          <label class="label">Email address</label>
        </div>

        <div class="input-group">
          <input class="input" type="password" name="password" placeholder=" " required>
          <label class="label">Password</label>
        </div>

        <div class="link-row" style="margin-top:8px">
          <a href="register.php">New user? Register</a>
          <a href="#" style="color:var(--accent);font-weight:600">Forgot?</a>
        </div>

        <div style="margin-top:16px">
          <button class="btn" type="submit">Login to Continue</button>
        </div>

        <div class="note">By continuing you agree to the terms & conditions.</div>
      </form>
    </div>

  </div>
</div>
</body>
</html>
