<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['google_visitor_user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['google_visitor_user_id'];
$name = $_SESSION['google_visitor_name'];
$email = $_SESSION['google_visitor_email'];

$stmt = $conn->prepare("SELECT college FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$currentCollege = $user['college'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Complete Visitor Check-In</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f6f9; padding:30px; }
.box { max-width:500px; margin:40px auto; background:#fff; padding:30px; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.08); }
label { display:block; margin-top:14px; margin-bottom:8px; font-weight:bold; }
input, select, button { width:100%; padding:12px; border-radius:10px; border:1px solid #ccc; }
button { margin-top:18px; background:#1f3c88; color:#fff; border:none; font-weight:bold; }
</style>
</head>
<body>
<div class="box">
    <h2>Complete Visitor Check-In</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>

    <form action="process_google_visitor.php" method="POST">
        <label for="college">College</label>
        <select name="college" id="college" required>
            <option value="">Select College</option>
            <option value="College of Computer Studies" <?php echo $currentCollege === 'College of Computer Studies' ? 'selected' : ''; ?>>College of Computer Studies</option>
            <option value="College of Engineering" <?php echo $currentCollege === 'College of Engineering' ? 'selected' : ''; ?>>College of Engineering</option>
            <option value="College of Business Administration" <?php echo $currentCollege === 'College of Business Administration' ? 'selected' : ''; ?>>College of Business Administration</option>
            <option value="College of Arts and Sciences" <?php echo $currentCollege === 'College of Arts and Sciences' ? 'selected' : ''; ?>>College of Arts and Sciences</option>
            <option value="College of Education" <?php echo $currentCollege === 'College of Education' ? 'selected' : ''; ?>>College of Education</option>
        </select>

        <label for="purpose">Purpose of Visit</label>
        <select name="purpose" id="purpose" required>
            <option value="">Select Purpose</option>
            <option value="Reading">Reading</option>
            <option value="Studying">Studying</option>
            <option value="Researching">Researching</option>
            <option value="Using the computer">Using the computer</option>
        </select>

        <button type="submit">Finish Check-In</button>
    </form>
</div>
</body>
</html>