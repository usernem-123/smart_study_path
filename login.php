<?php
session_start();
require 'core/db.php'; // your database connection

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register - Smart Study Path</title>
    <link rel="shortcut icon" href="logo.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ================= General ================= */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #c3cfe2, #f5f7fa);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* ================= Form Card ================= */
        .form-card {
            width: 100%;
            max-width: 380px;
            padding: 35px 25px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all 0.3s ease;
        }
        .form-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 45px rgba(0,0,0,0.18);
        }

        /* ================= Header ================= */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1e1f28;
        }
        .header .catchy {
            font-size: 16px;
            font-weight: 500;
            color: #57606f;
            margin-top: 5px;
        }

        /* ================= Input Fields ================= */
        .form-card input {
            width: 90%;
            max-width: 320px;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 12px;
            border: 1px solid #d1d8e0;
            font-size: 15px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(8px);
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.05);
        }
        .form-card input:focus {
            outline: none;
            border-color: #00a8ff;
            box-shadow: 0 0 10px rgba(0,168,255,0.2);
        }

        /* ================= Buttons ================= */
        .form-card button {
            width: 90%;
            max-width: 320px;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            background: linear-gradient(135deg, #00a8ff, #0097e6);
            color: #fff;
            border: none;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .form-card button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        /* ================= Links ================= */
        .form-card p {
            text-align: center;
            margin-top: 12px;
            font-size: 14px;
        }
        .form-card p a {
            color: #00a8ff;
            font-weight: 600;
            text-decoration: none;
            position: relative;
            transition: all 0.3s ease;
        }
        .form-card p a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #00a8ff;
            transition: width 0.3s ease;
        }
        .form-card p a:hover::after {
            width: 100%;
        }
        .form-card p a:hover {
            color: #0097e6;
        }

        /* ================= Responsive ================= */
        @media(max-width: 450px){
            .form-card {
                padding: 25px 20px;
            }
            .header h1 {
                font-size: 28px;
            }
            .header .catchy {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <div class="form-card">
        <div class="header">
            <h1>Smart Study Path</h1>
            <div class="catchy">Login to access your personalized study plan</div>
        </div>

        <!-- ================= Login Form ================= -->
        <form action="login.php" method="post">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>

</body>
</html>
