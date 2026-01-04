<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$student_name = $_SESSION['full_name'] ?? 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body{<?php echo $theme === 'light' ? 'background:#f5f5f5;color:#1a1a1a' : 'background:#000;color:#fff'; ?>}
        .header{<?php echo $theme === 'light' ? 'background:#fff;border-bottom:1px solid #e0e0e0' : 'background:#0a0a0a;border-bottom:1px solid #1a1a1a'; ?>}
        .nav-card{<?php echo $theme === 'light' ? 'background:#fff;border:1px solid #e0e0e0' : 'background:#0a0a0a;border:1px solid #1a1a1a'; ?>}
        .nav-card:hover{<?php echo $theme === 'light' ? 'border-color:#ccc' : 'border-color:#2a2a2a'; ?>}
        .nav-card p{<?php echo $theme === 'light' ? 'color:#666' : 'color:#666'; ?>}
        .welcome-message p{<?php echo $theme === 'light' ? 'color:#666' : 'color:#666'; ?>}
        .logout-btn{<?php echo $theme === 'light' ? 'background:#f5f5f5;border:1px solid #e0e0e0;color:#1a1a1a' : 'background:#1a1a1a;border:1px solid #2a2a2a;color:#fff'; ?>}
        .logout-btn:hover{<?php echo $theme === 'light' ? 'background:#e8e8e8' : 'background:#2a2a2a'; ?>}
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="welcome"><?php echo htmlspecialchars($student_name); ?></div>
            <form method="POST" action="logout.php" style="display:inline">
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>
    <div class="main-container">
        <div class="welcome-message">
            <h1>Welcome, <?php echo htmlspecialchars($student_name); ?>!</h1>
            <p>Manage your account and view your information</p>
        </div>
        <div class="nav-cards">
            <a href="preference.php" class="nav-card">
                <h3>Preferences</h3>
                <p>Theme settings</p>
            </a>
            <a href="dashboard.php" class="nav-card">
                <h3>Dashboard</h3>
                <p>Overview</p>
            </a>
            <a href="dashboard.php" class="nav-card">
                <h3>Grades</h3>
                <p>Performance</p>
            </a>
        </div>
    </div>
</body>
</html>
