<?php
// admin/rankings.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = "Invalid CSRF.";
    } else {
        if (!empty($_POST['recalc'])) {
            recalc_rankings($pdo); //changed here
            $msg = "Rankings recalculated.";
        }
    }
}

// fetch rankings with club names
$rows = $pdo->query("SELECT r.*, c.club_name FROM rankings r JOIN clubs c ON r.club_id = c.id ORDER BY r.points DESC")->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Rankings</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1>Rankings</h1>
    <?php if ($msg): ?><div class="success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
      <!-- changed here -->
      <button type="submit" name="recalc" value="1">Recalculate Rankings</button>
    </form>
    <table>
      <thead><tr><th>Club</th><th>Pts</th><th>W</th><th>D</th><th>L</th><th>GF</th><th>GA</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?=htmlspecialchars($r['club_name'])?></td>
            <td><?=intval($r['points'])?></td>
            <td><?=intval($r['wins'])?></td>
            <td><?=intval($r['draws'])?></td>
            <td><?=intval($r['losses'])?></td>
            <td><?=intval($r['goals_for'])?></td>
            <td><?=intval($r['goals_against'])?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body></html>
