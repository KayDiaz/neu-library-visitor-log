<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$date_filter = isset($_GET["date_filter"]) ? trim($_GET["date_filter"]) : "";

$todayQuery = "SELECT COUNT(*) AS total_today FROM visitor_logs WHERE visit_date = CURDATE()";
$todayResult = mysqli_query($conn, $todayQuery);
$todayCount = mysqli_fetch_assoc($todayResult)["total_today"];

$weekQuery = "SELECT COUNT(*) AS total_week FROM visitor_logs WHERE YEARWEEK(visit_date, 1) = YEARWEEK(CURDATE(), 1)";
$weekResult = mysqli_query($conn, $weekQuery);
$weekCount = mysqli_fetch_assoc($weekResult)["total_week"];

$monthQuery = "SELECT COUNT(*) AS total_month FROM visitor_logs WHERE MONTH(visit_date) = MONTH(CURDATE()) AND YEAR(visit_date) = YEAR(CURDATE())";
$monthResult = mysqli_query($conn, $monthQuery);
$monthCount = mysqli_fetch_assoc($monthResult)["total_month"];

$blockedQuery = "SELECT COUNT(*) AS total_blocked FROM users WHERE is_blocked = 1 AND role = 'visitor'";
$blockedResult = mysqli_query($conn, $blockedQuery);
$blockedCount = mysqli_fetch_assoc($blockedResult)["total_blocked"];

$collegeQuery = "
    SELECT u.college, COUNT(v.id) AS total
    FROM visitor_logs v
    JOIN users u ON v.user_id = u.id
    GROUP BY u.college
";
$collegeResult = mysqli_query($conn, $collegeQuery);

$sql = "
    SELECT 
        u.id AS user_id,
        u.name,
        u.email,
        u.college,
        u.is_blocked,
        v.id AS log_id,
        v.purpose,
        v.visit_date
    FROM visitor_logs v
    JOIN users u ON v.user_id = u.id
    WHERE 1=1
";

$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.college LIKE ?)";
    $searchValue = "%" . $search . "%";
    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;
    $types .= "sss";
}

if (!empty($date_filter)) {
    $sql .= " AND v.visit_date = ?";
    $params[] = $date_filter;
    $types .= "s";
}

$sql .= " ORDER BY v.visit_date DESC, v.id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$logsResult = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NEU Library</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .header h2 {
            margin: 0;
            color: #1f3c88;
        }

        .logout-btn {
            background: #c0392b;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin: 0 0 10px;
            color: #555;
            font-size: 16px;
        }

        .card p {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
            color: #1f3c88;
        }

        .section {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .section h3 {
            margin-top: 0;
            color: #1f3c88;
        }

        .college-boxes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }

        .college-box {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            background: #fafafa;
        }

        .college-box strong {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 180px 140px;
            gap: 10px;
            margin-bottom: 15px;
        }

        .filter-form input,
        .filter-form button {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .filter-form button {
            background: #1f3c88;
            color: white;
            border: none;
            cursor: pointer;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #f1f3f6;
        }

        .status-active {
            color: green;
            font-weight: bold;
        }

        .status-blocked {
            color: red;
            font-weight: bold;
        }

        .action-btn {
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            color: white;
            font-size: 13px;
        }

        .block-btn {
            background: #c0392b;
        }

        .unblock-btn {
            background: #27ae60;
        }

        @media (max-width: 768px) {
            .filter-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?></h2>
    <a class="logout-btn" href="logout.php">Logout</a>
</div>

<div class="cards">
    <div class="card">
        <h3>Visitors Today</h3>
        <p><?php echo $todayCount; ?></p>
    </div>
    <div class="card">
        <h3>Visitors This Week</h3>
        <p><?php echo $weekCount; ?></p>
    </div>
    <div class="card">
        <h3>Visitors This Month</h3>
        <p><?php echo $monthCount; ?></p>
    </div>
    <div class="card">
        <h3>Blocked Users</h3>
        <p><?php echo $blockedCount; ?></p>
    </div>
</div>

<div class="section">
    <h3>Visitors per College</h3>
    <div class="college-boxes">
        <?php while ($college = mysqli_fetch_assoc($collegeResult)): ?>
            <div class="college-box">
                <strong><?php echo htmlspecialchars($college["college"]); ?></strong>
                <span><?php echo $college["total"]; ?> visitors</span>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="section">
    <h3>Visitor Records</h3>

    <form class="filter-form" method="GET" action="">
        <input
            type="text"
            name="search"
            placeholder="Search by name, email, or college"
            value="<?php echo htmlspecialchars($search); ?>"
        >
        <input
            type="date"
            name="date_filter"
            value="<?php echo htmlspecialchars($date_filter); ?>"
        >
        <button type="submit">Search</button>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>College</th>
                    <th>Purpose</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($logsResult->num_rows > 0): ?>
                    <?php while ($row = $logsResult->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["email"]); ?></td>
                            <td><?php echo htmlspecialchars($row["college"]); ?></td>
                            <td><?php echo htmlspecialchars($row["purpose"]); ?></td>
                            <td><?php echo htmlspecialchars($row["visit_date"]); ?></td>
                            <td>
                                <?php if ($row["is_blocked"] == 1): ?>
                                    <span class="status-blocked">Blocked</span>
                                <?php else: ?>
                                    <span class="status-active">Active</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row["is_blocked"] == 1): ?>
                                    <a class="action-btn unblock-btn" href="toggle_block.php?id=<?php echo $row["user_id"]; ?>&action=unblock">Unblock</a>
                                <?php else: ?>
                                    <a class="action-btn block-btn" href="toggle_block.php?id=<?php echo $row["user_id"]; ?>&action=block">Block</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No visitor records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>