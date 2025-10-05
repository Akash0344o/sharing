<?php
require_once "../includes/db.php";
require_once "../includes/functions.php";
require_once "../includes/auth.php";
require_login('club');

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'])) {
    $name = sanitize_input($_POST['name']);
    $social_links = json_encode($_POST['social'] ?? []);

    // Logo upload
    $logo_result = handle_file_upload($_FILES['logo'], ['png','jpg','jpeg'], 2*1024*1024, "../uploads/logos");
    if ($logo_result['status']) {
        $logo = $logo_result['filename'];
        $stmt = $db->prepare("UPDATE clubs SET name=?, social_links=?, logo=? WHERE user_id=?");
        $stmt->execute([$name, $social_links, $logo, $user_id]);
    } else {
        $stmt = $db->prepare("UPDATE clubs SET name=?, social_links=? WHERE user_id=?");
        $stmt->execute([$name, $social_links, $user_id]);
    }
}
$stmt = $db->prepare("SELECT * FROM clubs WHERE user_id=?");
$stmt->execute([$user_id]);
$club = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Edit Club Profile</title><link rel="stylesheet" href="../css/style.css"></head>
<body>
<div class="form-container">
<h2>Edit Club Profile</h2>
<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
  <input type="text" name="name" value="<?= htmlspecialchars($club['name']); ?>" required>
  <input type="file" name="logo">
  <label>Social Links:</label>
  <input type="url" name="social[facebook]" placeholder="Facebook">
  <input type="url" name="social[twitter]" placeholder="Twitter">
  <button type="submit">Save</button>
</form>
</div>
</body>
</html>
