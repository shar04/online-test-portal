<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Skill Testing Portal</title>
    <link rel="stylesheet" href="assets/style.css">

    <style>
        /* Extra homepage styling */
        .home-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: linear-gradient(180deg, #6a11cb, #2575fc);
        }

        .home-card {
            width: 100%;
            max-width: 620px;
            padding: 40px 32px;
            border-radius: 18px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            backdrop-filter: blur(16px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.4);
            text-align: center;
            animation: fadeUp 0.8s ease;
        }

        @keyframes fadeUp {
            0% { transform: translateY(40px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        .home-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .home-sub {
            font-size: 16px;
            color: #cbd5e1;
            margin-bottom: 26px;
            line-height: 1.6;
        }

        .home-btns {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 20px;
        }

        .home-btns a {
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="home-wrap">
    <div class="home-card">

        <!-- Logo Circle -->
        <div style="
            width:90px;
            height:90px;
            border-radius:50%;
            background:linear-gradient(135deg,#00d4ff,#7c4dff);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:36px;
            font-weight:800;
            margin:0 auto 18px;
            color:#031222;
            box-shadow:0 10px 30px rgba(0,0,0,0.4);
        ">
            🧠
        </div>

        <h1 class="home-title">Online Student Skill Testing Portal</h1>
        <p class="home-sub">
            A modern platform for students to attempt quizzes and for admins to manage
            questions & results seamlessly.
        </p>

        <div class="home-btns">
            <a href="login.php">
                <button class="btn">Student Login</button>
            </a>
            <a href="admin/admin_login.php">
                <button class="btn">Admin Login</button>
            </a>
        </div>
    </div>
</div>

</body>
</html>
