<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['google_visitor_user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = (int)$_SESSION['google_visitor_user_id'];
$college = trim($_POST['college'] ?? '');
$purpose = trim($_POST['purpose'] ?? '');

if ($college === '' || $purpose === '') {
    die("College and purpose are required.");
}

$update = $conn->prepare("UPDATE users SET college = ? WHERE id = ?");
$update->bind_param("si", $college, $user_id);
$update->execute();

$visit_date = date("Y-m-d");
$insert = $conn->prepare("INSERT INTO visitor_logs (user_id, purpose, visit_date) VALUES (?, ?, ?)");
$insert->bind_param("iss", $user_id, $purpose, $visit_date);
$insert->execute();

unset($_SESSION['google_visitor_user_id'], $_SESSION['google_visitor_name'], $_SESSION['google_visitor_email']);

echo "
<!DOCTYPE html>
<html>
<head>
<title>Visit Logged</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f6f9;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}
.box{background:#fff;padding:30px;border-radius:14px;box-shadow:0 6px 18px rgba(0,0,0,.08);text-align:center;width:380px;}
a{display:inline-block;margin-top:16px;padding:10px 14px;background:#1f3c88;color:#fff;text-decoration:none;border-radius:10px;}
</style>
</head>
<body>
<div class='box'>
    <h2>Welcome to NEU Library</h2>
    <p>Your visit has been logged successfully.</p>
    <a href='index.php'>Back to Visitor Page</a>
</div>
</body>
</html>
";
?>