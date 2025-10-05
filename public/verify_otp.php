<?php
// public/verify_otp.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

session_start();
$errors = [];
$success = null;

if (empty($_SESSION['pending_user_id'])) {
    header('Location: /register.php');
    exit;
}
$user_id = $_SESSION['pending_user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered = trim($_POST['otp'] ?? '');
    $stmt = $pdo->prepare("SELECT otp_code, otp_expires, whatsapp, email FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $u = $stmt->fetch();
    if (!$u) $errors[] = "User not found.";
    else {
        if (new DateTime() > new DateTime($u['otp_expires'])) {
            $errors[] = "OTP expired. Please request a new one.";
        } elseif ($entered !== $u['otp_code']) {
            $errors[] = "Invalid OTP.";
        } else {
            // mark whatsapp verified
            $stmt = $pdo->prepare("UPDATE users SET whatsapp_verified = 1, otp_code = NULL, otp_expires = NULL WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = "WhatsApp verified. Please check your email to verify your address (link sent).";
            // send email verification link again (for demo)
            /*if (!empty($_SESSION['email_verification_token'])) {
               send_email_verification($u['email'], $_SESSION['email_verification_token']);
            }*/
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Verify WhatsApp OTP</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
  <main class="container">
    <h1>Enter WhatsApp OTP</h1>
    <?php if ($errors) echo "<div class='errors'>" . implode("<br>", array_map('htmlspecialchars', $errors)) . "</div>"; ?>
    <?php if ($success) echo "<div class='success'>" . htmlspecialchars($success) . "</div>"; ?>
    <form method="post" action="/verify_otp.php">
      <label>OTP<input name="otp" required></label>
      <button type="submit">Verify OTP</button>
    </form>
    <p><a href="/login.php">Go to Login</a></p>
  </main>
</body>
</html>
