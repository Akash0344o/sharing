<?php
require_once "../includes/db.php";
require_once "../includes/functions.php";
require_once "../includes/auth.php";
require_login('club');

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'])) {
    if (isset($_POST['create_fixture'])) {
        create_fixture($_POST['tournament_id'], $_POST['club1'], $_POST['club2'], $_POST['match_date'], $db);
    }
    if (isset($_POST['submit_score'])) {
        submit_score($_POST['fixture_id'], $_POST['club_id'], $_POST['score'], $db);
    }
}
$fixtures = $db->query("SELECT * FROM fixtures")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Club Fixtures</title><link rel="stylesheet" href="../css/style.css"></head>
<body>
<div class="form-container">
<h2>Submit Score</h2>
<form method="POST">
  <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
  <select name="fixture_id">
    <?php foreach ($fixtures as $f): ?>
      <option value="<?= $f['id'] ?>">Fixture <?= $f['id'] ?></option>
    <?php endforeach; ?>
  </select>
  <input type="hidden" name="club_id" value="<?= $club['id'] ?>">
  <input type="number" name="score" min="0">
  <button type="submit" name="submit_score">Submit Score</button>
</form>
</div>
</body>
</html>
