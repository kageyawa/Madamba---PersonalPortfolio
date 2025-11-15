<?php
session_start();
include '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// ✅ Fetch messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY date_sent DESC");
$messages = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Contact Messages</title>

<style>
/* ======== General Styles ======== */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #d3d3d3, #000000);
    color: white;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 100vh;
}

/* ======== Dashboard Container ======== */
.dashboard-box {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    padding: 40px 50px;
    border-radius: 40px;
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
    transition: 0.3s ease-in-out;
    width: 90%;
    max-width: 1000px;
    margin-top: 50px;
    text-align: center;
}

.dashboard-box:hover {
    transform: translateY(-5px);
}

/* ======== Heading ======== */
.dashboard-box h1 {
    font-size: 28px;
    margin-bottom: 25px;
    color: #ffe760;
    letter-spacing: 1px;
}

/* ======== Table ======== */
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 15px;
    overflow: hidden;
    color: white;
    margin-top: 20px;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    text-align: left;
}

th {
    background-color: rgba(255, 231, 96, 0.9);
    color: black;
    text-transform: uppercase;
}

tr:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

/* ======== Logout Button ======== */
.btn-logout {
    display: inline-block;
    margin-top: 30px;
    padding: 12px 25px;
    background: #d8d7d7;
    color: #000;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.2);
    transition: 0.3s ease-in-out;
}

.btn-logout:hover {
    background: #ffe600;
    transform: scale(1.05);
}

/* ======== Responsive ======== */
@media (max-width: 768px) {
    .dashboard-box {
        width: 95%;
        padding: 30px 20px;
    }

    table, th, td {
        font-size: 0.9rem;
    }

    th, td {
        padding: 10px;
    }

    .btn-logout {
        padding: 10px 18px;
    }
}
</style>
</head>
<body>

<div class="dashboard-box">
    <h1>Contact Messages Dashboard</h1>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date Sent</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $msg): ?>
                <tr>
                    <td><?= htmlspecialchars($msg['name']) ?></td>
                    <td><?= htmlspecialchars($msg['email']) ?></td>
                    <td><?= htmlspecialchars($msg['message']) ?></td>
                    <td><?= htmlspecialchars($msg['date_sent']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">No messages found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="logout.php" class="btn-logout">Logout</a>
</div>

</body>
</html>
