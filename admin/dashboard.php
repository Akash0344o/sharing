<?php
// admin/dashboard.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$pending_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role='club' AND approved = 0")->fetchColumn();
$tournaments_count = $pdo->query("SELECT COUNT(*) FROM tournaments")->fetchColumn();
$fixtures_count = $pdo->query("SELECT COUNT(*) FROM fixtures")->fetchColumn();
$news_count = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin Dashboard</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1>Admin Dashboard</h1>
    <nav>
      <a href="/admin/approve_clubs.php">Approve Clubs (<?=intval($pending_count)?>)</a> |
      <a href="/admin/tournaments.php">Tournaments (<?=intval($tournaments_count)?>)</a> |
      <a href="/admin/fixtures.php">Fixtures (<?=intval($fixtures_count)?>)</a> |
      <a href="/admin/rankings.php">Rankings</a> |
      <a href="/admin/news.php">News (<?=intval($news_count)?>)</a> |
      <a href="/logout.php">Logout</a>
    </nav>

    <section style="margin-top:18px;">
      <div class="grid">
        <div class="card">
          <h3>Pending Club Approvals</h3>
          <p><?=intval($pending_count)?></p>
          <p><a href="/admin/approve_clubs.php">Manage</a></p>
        </div>
        <div class="card">
          <h3>Tournaments</h3>
          <p><?=intval($tournaments_count)?></p>
          <p><a href="/admin/tournaments.php">Manage</a></p>
        </div>
        <div class="card">
          <h3>Fixtures</h3>
          <p><?=intval($fixtures_count)?></p>
          <p><a href="/admin/fixtures.php">Manage</a></p>
        </div>
        <div class="card">
          <h3>News</h3>
          <p><?=intval($news_count)?></p>
          <p><a href="/admin/news.php">Manage</a></p>
        </div>
      </div>
    </section>
  </main>
</body></html>
