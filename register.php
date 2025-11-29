<?php
include "database.php";
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $roll = mysqli_real_escape_string($conn,$_POST['roll']);
    $course = mysqli_real_escape_string($conn,$_POST['course']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = "SELECT id FROM students WHERE email='$email'";
    if(mysqli_num_rows(mysqli_query($conn,$check))>0){
      $err = "Email already registered.";
    } else {
      $ins = "INSERT INTO students (name,email,roll,course,password) VALUES ('$name','$email','$roll','$course','$pass')";
      if(mysqli_query($conn,$ins)){ header('Location: login.php'); exit; }
      else $err = "Failed to register. Try again.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Online Test</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/script.js" defer></script>
</head>
<body>
<div class="page-wrap">
  <div class="card" role="main">
    <div class="card-visual">
      <div class="brand">
        <div class="logo">OT</div>
        <div>
          <h3>Join the Portal</h3>
          <div style="color:var(--muted);font-size:13px">Create your student account</div>
        </div>
      </div>

      <div style="margin-top:18px" class="marks">
        <div class="mark-bullet"><div class="dot"></div><div><strong>Save results</strong> — track past attempts</div></div>
        <div class="mark-bullet"><div class="dot"></div><div><strong>Safe & private</strong> — secure sessions</div></div>
        <div class="mark-bullet"><div class="dot"></div><div><strong>Mobile-friendly</strong> — works on phones & laptops</div></div>
      </div>

    </div>

    <div class="form-col">
      <h2>Create account</h2>
      <p class="sub">Enter your details to sign up.</p>

      <?php if($err): ?>
        <div style="background:rgba(220,30,50,0.08); color:#ffd8d8;padding:10px;border-radius:8px;margin-bottom:12px;border:1px solid rgba(220,30,50,0.12)"><?=htmlspecialchars($err)?></div>
      <?php endif; ?>

      <form method="post" action="register.php" autocomplete="off">
        <div class="input-group"><input class="input" name="name" placeholder=" " required><label class="label">Full name</label></div>
        <div class="input-group"><input class="input" type="email" name="email" placeholder=" " required><label class="label">Email</label></div>
        <div class="input-group"><input class="input" name="roll" placeholder=" " required><label class="label">Roll number</label></div>
        <div class="input-group"><input class="input" name="course" placeholder=" " required><label class="label">Course / Branch</label></div>
        <div class="input-group"><input class="input" type="password" name="password" placeholder=" " required><label class="label">Create password</label></div>

        <div style="margin-top:8px" class="link-row">
          <a href="login.php">Already registered? Login</a>
        </div>

        <div style="margin-top:16px">
          <button class="btn" type="submit">Create account</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
