<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = isset($_GET['error']) ? $_GET['error'] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - NEU Library</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
    background-image: url('library.jpg');
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

        .login-wrapper {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 22px;
            overflow: hidden;
            background: rgba(255,255,255,0.10);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.18);
            box-shadow: 0 10px 35px rgba(0,0,0,0.18);
        }

        .left-panel {
            background: rgba(24, 52, 120, 0.82);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-panel h1 {
            font-size: 34px;
            margin-bottom: 14px;
        }

        .left-panel p {
            line-height: 1.7;
            font-size: 15px;
            opacity: 0.95;
        }

        .left-panel .badge {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(255,255,255,0.18);
            font-size: 14px;
        }

        .right-panel {
            background: rgba(255,255,255,0.88);
            padding: 40px;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            color: #1f3c88;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .error {
            background: #ffe5e5;
            color: #b30000;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d7dbe7;
            border-radius: 12px;
            background: #f8fbff;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #1f3c88;
            box-shadow: 0 0 0 3px rgba(31, 60, 136, 0.10);
            background: white;
        }

        .login-btn, .back-btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 13px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .login-btn {
            background: #1f3c88;
            color: white;
            margin-top: 6px;
        }

        .login-btn:hover {
            background: #162d66;
        }

        .back-btn {
            margin-top: 12px;
            background: white;
            border: 2px solid #1f3c88;
            color: #1f3c88;
        }

        .back-btn:hover {
            background: #1f3c88;
            color: white;
        }

        .divider {
            text-align: center;
            margin: 18px 0;
            color: #888;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .left-panel, .right-panel {
                padding: 30px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="left-panel">
            <h1>NEU Library Admin Portal</h1>
            <p>
                Securely monitor visitor activity, search records, filter by date,
                and manage users from one dashboard.
            </p>
            
        </div>

        <div class="right-panel">
            <div class="title">Admin Login</div>
            <div class="subtitle">Sign in using your admin account.</div>

            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="process_admin_login.php" method="POST">
                <div class="form-group">
                    <label for="email">Admin Email</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>
            <a href="google_login.php?role=admin" class="back-btn" style="margin-top:10px;">Continue with Google</a>

            <div class="divider">or</div>

            <a href="index.php" class="back-btn">Back to Visitor Page</a>
        </div>
    </div>
</body>
</html>