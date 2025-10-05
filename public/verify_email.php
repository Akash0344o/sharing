<?php
// public/verify_email.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();

$token = $_GET['token'] ?? '';
$ok = false;
if ($token) {
    if (!empty($_SESSION['email_verification_token']) && $_SESSION['email_verification_token'] === $token) {
        $user_id = $_SESSION['email_user_id'] ?? null;
        if ($user_id) {
            $stmt = $pdo->prepare("UPDATE users SET email_verified = 1 WHERE id = ?");
            $stmt->execute([$user_id]);
            $ok = true;
            unset($_SESSION['email_verification_token'], $_SESSION['email_user_id']);
        }
    } else {
        // fallback: decode token if created differently
        $decoded = @base64_decode($token);
        if ($decoded) {
            [$id, $rand] = explode(':', $decoded) + [null,null];
            if ($id) {
                $stmt = $pdo->prepare("UPDATE users SET email_verified = 1 WHERE id = ?");
                $stmt->execute([$id]);
                $ok = true;
            }
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Email Verification</title></head><body>
<main class="container">
<?php if ($ok): ?>
  <h2>Email verified</h2>
  <p>Your email has been verified. You can <a href="/login.php">login</a>.</p>
<?php else: ?>
  <h2>Verification failed</h2>
  <p>Token invalid or expired.</p>
<?php endif; ?>
</main>
</body></html>
