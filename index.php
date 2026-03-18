<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEU Library Visitor Log</title>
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

        .wrapper {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(255 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .left-panel {
            background: rgba(31, 60, 136, 0.85);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-panel h1 {
            font-size: 34px;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .left-panel p {
            font-size: 16px;
            line-height: 1.7;
            opacity: 0.95;
        }

        .left-panel .tag {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: rgba(255,255,255,0.18);
            border-radius: 999px;
            font-size: 14px;
        }

        .right-panel {
            padding: 40px;
            background: rgba(255,255,255,0.85);
        }

        .form-title {
            font-size: 28px;
            color: #1f3c88;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-subtitle {
            color: #666;
            margin-bottom: 28px;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d6dbe6;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: 0.2s ease;
            background: #f9fbff;
        }

        input:focus, select:focus {
            border-color: #1f3c88;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(31, 60, 136, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #1f3c88;
            color: #fff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s ease;
            margin-top: 8px;
        }

        .submit-btn:hover {
            background: #162d66;
        }

        .footer-note {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            color: #777;
        }

        @media (max-width: 900px) {
            .wrapper {
                grid-template-columns: 1fr;
            }

            .left-panel {
                padding: 35px 25px;
            }

            .right-panel {
                padding: 30px 25px;
            }

            .left-panel h1 {
                font-size: 28px;
            }
        }
    .admin-btn {
    display: block;
    text-align: center;
    margin-top: 12px;
    padding: 12px;
    border-radius: 12px;
    text-decoration: none;
    background: #ffffff;
    border: 2px solid #1f3c88;
    color: #1f3c88;
    font-weight: bold;
    transition: 0.2s ease;
}

.admin-btn:hover {
    background: #1f3c88;
    color: white;
}
.google-btn {
    display: block;
    width: 100%;
    text-align: center;
    margin-top: 12px;
    padding: 13px;
    border-radius: 12px;
    text-decoration: none;
    background: white;
    border: 1px solid #d7dbe7;
    color: #333;
    font-weight: bold;
}
.google-btn:hover {
    background: #f6f8fc;
}
    </style>
</head>
<body>

    <div class="wrapper">
        <div class="left-panel">
            <h1>NEU Library Visitor Log</h1>
            <p>
                Record and manage visitor entries efficiently using institutional email validation.
                Visitors can log their purpose of visit, while administrators can monitor daily,
                weekly, and monthly visitor activity.
            </p>
        
        </div>

        <div class="right-panel">
            <div class="form-title">Visitor Check-In</div>
            <div class="form-subtitle">Please fill out the form below to log your library visit.</div>

            <form action="process_visitor.php" method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Institutional Email</label>
                    <input type="email" name="email" id="email" placeholder="example@neu.edu.ph" required>
                </div>

                <div class="form-group">
                    <label for="college">College</label>
                    <select name="college" id="college" required>
                        <option value="">Select College</option>
                        <option value="College of Computer Studies">College of Computer Studies</option>
                        <option value="College of Engineering">College of Engineering</option>
                        <option value="College of Business Administration">College of Business Administration</option>
                        <option value="College of Arts and Sciences">College of Arts and Sciences</option>
                        <option value="College of Education">College of Education</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="purpose">Purpose of Visit</label>
                    <select name="purpose" id="purpose" required>
                        <option value="">Select Purpose</option>
                        <option value="Reading">Reading</option>
                        <option value="Studying">Studying</option>
                        <option value="Researching">Researching</option>
                        <option value="Using the computer">Using the computer</option>
                    </select>
                </div>

                <button type="submit" class="submit-btn">Log Visit</button>
            </form>
            <a href="google_login.php?role=visitor" class="google-btn">Continue with Google</a>

            <div class="footer-note">
                    Only valid NEU institutional emails are accepted.
            </div>

                    <a href="admin_login.php" class="admin-btn">Admin Login</a>
            </div>
        </div>
    </div>

</body>
</html>