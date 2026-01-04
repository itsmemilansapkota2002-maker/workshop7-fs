<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$current_theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $theme = $_POST['theme'] ?? 'light';
    setcookie('theme', $theme, time() + 86400 * 30);
    $current_theme = $theme;
    $message = 'Theme saved';
    header('Location: preference.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preferences</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body{<?php echo $current_theme === 'light' ? 'background:#f5f5f5;color:#1a1a1a' : 'background:#000;color:#fff'; ?>}
        .header{<?php echo $current_theme === 'light' ? 'background:#fff;border-bottom:1px solid #e0e0e0' : 'background:#0a0a0a;border-bottom:1px solid #1a1a1a'; ?>}
        .card{<?php echo $current_theme === 'light' ? 'background:#fff;border:1px solid #e0e0e0' : 'background:#0a0a0a;border:1px solid #1a1a1a'; ?>}
        .radio-option label{<?php echo $current_theme === 'light' ? 'background:#f5f5f5;border:1px solid #e0e0e0' : 'background:#000;border:1px solid #1a1a1a'; ?>}
        .radio-option input[type="radio"]:checked + label{<?php echo $current_theme === 'light' ? 'border-color:#333;background:#e8e8e8' : 'border-color:#fff;background:#1a1a1a'; ?>}
        .nav-link{<?php echo $current_theme === 'light' ? 'background:#f5f5f5;border:1px solid #e0e0e0;color:#1a1a1a' : 'background:#1a1a1a;border:1px solid #2a2a2a;color:#fff'; ?>}
        .nav-link:hover{<?php echo $current_theme === 'light' ? 'background:#e8e8e8' : 'background:#2a2a2a'; ?>}
        .btn{<?php echo $current_theme === 'light' ? 'background:#1a1a1a;color:#fff' : 'background:#fff;color:#000'; ?>}
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="header-title">Preferences</div>
            <a href="dashboard.php" class="nav-link">Dashboard</a>
        </div>
    </div>
    <div class="main-container">
        <div class="card">
            <h1>Theme</h1>
            <?php if ($message): ?>
                <div class="success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group-large">
                    <label>Select theme</label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="light" name="theme" value="light" <?php echo $current_theme === 'light' ? 'checked' : ''; ?>>
                            <label for="light">Light</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="dark" name="theme" value="dark" <?php echo $current_theme === 'dark' ? 'checked' : ''; ?>>
                            <label for="dark">Dark</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn">Save</button>
            </form>
        </div>
    </div>
</body>
</html>
