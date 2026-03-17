<?php
session_start();
include "../config.php";

$redirect_url = $_GET['redirect_url'] ?? 'dashboard.php?page=home';

// === VERSI AMAN ===
// $allowed_urls = ['dashboard.php?page=home'];
// $redirect_url = $_GET['redirect_url'] ?? 'dashboard.php?page=home';
// if (!in_array($redirect_url, $allowed_urls)) {
//     $redirect_url = 'dashboard.php?page=home';
// }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sso_token = $_POST['sso_token'] ?? '';
    $generated = $_POST['generated'] ?? '0';

    $stmt = $conn->prepare("SELECT * FROM users WHERE sso_token = ?");
    $stmt->bind_param("s", $sso_token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['logged_in'] = true;
        $_SESSION['sso_token'] = $sso_token;
        header("Location: " . $redirect_url . "&sso_token=" . urlencode($sso_token));
        
        // === VERSI AMAN ===
        // header("Location: " . $redirect_url);
        
        exit;
    }

    if ($generated === "1") {
        $stmt = $conn->prepare("INSERT INTO users (sso_token) VALUES (?)");
        $stmt->bind_param("s", $sso_token);

        if ($stmt->execute()) {
            $_SESSION['logged_in'] = true;
            $_SESSION['sso_token'] = $sso_token;
            header("Location: " . $redirect_url . "&sso_token=" . urlencode($sso_token));
            exit;
        } else {
            $error = "Token gagal disimpan.";
        }
    } else {
        $error = "Invalid SSO token.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>fb_oauth</title>
    <link rel="stylesheet" href="../styles/style-fb_oauth.css">
</head>

<body>
    <div class="fb-wrapper">
        <div class="fb-logo">
            <img src="../assets/fb-logo.png" alt="FB">
        </div>
        <div class="fb-divider"></div>
        <div class="fb-login-box">
            <h1>Log in to FB</h1>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="fb_oauth.php?redirect_url=<?php echo urlencode($redirect_url); ?>">
                <input type="hidden" id="generated" name="generated" value="0">
                <input id="sso_token" class="fb-input" type="text" name="sso_token" placeholder="SSO token" required>
                <button type="button" class="generate-btn" onclick="generateToken()">Generate Token</button>
                <button class="fb-login-btn" type="submit">Log in</button>
            </form>
        </div>
    </div>
    <footer>
        <p>© 2019 FB</p>
    </footer>
    <script>
        function generateToken(length = 32) {
            const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
            let token = "";

            for (let i = 0; i < length; i++) {
                token += chars.charAt(Math.floor(Math.random() * chars.length));
            }

            document.getElementById("sso_token").value = token;
            document.getElementById("generated").value = "1";
        }
        setTimeout(() => {
            const alertBox = document.querySelector('.alert');
            if (alertBox) {
                alertBox.style.transition = "opacity 0.5s ease";
                alertBox.style.opacity = "0";

                setTimeout(() => {
                    alertBox.remove();
                }, 500);
            }
        }, 2000);
    </script>
</body>

</html>