<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.html");
    exit;
}

$sso_token = $_SESSION['sso_token'];
// $sso_token = isset($_GET['sso_token']) ? $_GET['sso_token'] : $_SESSION['sso_token'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>accounts.apikgames.com/dashboard</title>
    <link rel="stylesheet" href="../styles/style-dashboard.css">
</head>

<body>
    <header>
        <div class="nav">
            <div class="logo">
                <a href="dashboard.php">
                    <div class="ap-logo">
                        <img src="../assets/ap-logo.png" alt="Apik Games">
                    </div>
                    <div class="logo-text">
                        <h1>FORNAIT</h1>
                        <span>by Apik Games</span>
                    </div>
                </a>
            </div>
            <div class="user-info">
                <span class="token-display"><?php echo htmlspecialchars($sso_token); ?></span>
                <a class="signout-btn" href="logout.php">Log out</a>
            </div>
        </div>
    </header>
    <section class="hero">
        <img src="../assets/game.png" alt="game" class="hero-img">
        <div class="hero-content">
            <a class="hero-btn" href="#">PLAY NOW</a>
        </div>
    </section>
</body>
</html>