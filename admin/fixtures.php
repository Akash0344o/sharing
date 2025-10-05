<?php
// admin/fixtures.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = "Invalid CSRF token.";
    } else {
        if (($_POST['action'] ?? '') === 'approve_score') {
            $fid = intval($_POST['fixture_id']);
            // mark fixture approved by admin
            $pdo->prepare("UPDATE fixtures SET approved_by_admin = 1 WHERE id = ?")->execute([$fid]);
            // recalc rankings
            recalc_rankings($pdo);
            $msg = "Fixture score approved and rankings recalculated.";
        } elseif (($_POST['action'] ?? '') === 'create_fixture') {
            $tourn = intval($_POST['tournament_id'] ?: 0) ?: null;
            $home = intval($_POST['home_club_id']);
            $away = intval($_POST['away_club_id']);
            $date = $_POST['date'] ?? null;
            $pdo->prepare("INSERT INTO fixtures (tournament_id, date, home_club_id, away_club_id, status) VALUES (?, ?, ?, ?, 'scheduled')")
                ->execute([$tourn, $date, $home, $away]);
            $msg = "Fixture created.";
        }
    }
}

// pending submissions:
$pending = $pdo->query("SELECT f.*, ch.club_name AS home_name, ca.club_name AS away_name, u.email AS submitted_by_email
  FROM fixtures f
  JOIN clubs ch ON f.home_club_id = ch.id
  JOIN clubs ca ON f.away_club_id = ca.id
  LEFT JOIN users u ON f.submitted_by_club = u.id
  WHERE f.status = 'finished' AND f.approved_by_admin = 0 ORDER BY f.date DESC")->fetchAll();

// clubs & tournaments for creation
$clubs = $pdo->query("SELECT id, club_name FROM clubs ORDER BY club_name")->fetchAll();
$tournaments = $pdo->query("SELECT id, title FROM tournaments ORDER BY start_date DESC")->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Manage Fixtures</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1>Manage Fixtures</h1>
    <?php if ($msg): ?><div class="success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

    <section>
      <h2>Create Fixture</h2>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
        <!-- changed here -->
        <input type="hidden" name="action" value="create_fixture">
        <label>Tournament
          <select name="tournament_id">
            <option value="">(none)</option>
            <?php foreach ($tournaments as $t): ?><option value="<?=intval($t['id'])?>"><?=htmlspecialchars($t['title'])?></option><?php endforeach; ?>
          </select>
        </label>
        <label>Home
          <select name="home_club_id"><?php foreach ($clubs as $c) echo "<option value=\"{$c['id']}\">" . htmlspecialchars($c['club_name']) . "</option>"; ?></select>
        </label>
        <label>Away
          <select name="away_club_id"><?php foreach ($clubs as $c) echo "<option value=\"{$c['id']}\">" . htmlspecialchars($c['club_name']) . "</option>"; ?></select>
        </label>
        <label>Date & time<input type="datetime-local" name="date" required></label>
        <button type="submit">Create</button>
      </form>
    </section>

    <section>
      <h2>Pending Submitted Scores</h2>
      <?php if (empty($pending)): ?><p>No pending submissions.</p><?php else: ?>
        <table>
          <thead><tr><th>Date</th><th>Fixture</th><th>Score</th><th>Submitted By</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($pending as $p): ?>
              <tr>
                <td><?=htmlspecialchars($p['date'])?></td>
                <td><?=htmlspecialchars($p['home_name'])?> vs <?=htmlspecialchars($p['away_name'])?></td>
                <td><?=intval($p['home_score'])?> - <?=intval($p['away_score'])?></td>
                <td><?=htmlspecialchars($p['submitted_by_email'] ?? 'Club')?></td>
                <td>
                  <form method="post" style="display:inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                    <!-- changed here -->
                    <input type="hidden" name="action" value="approve_score">
                    <input type="hidden" name="fixture_id" value="<?=intval($p['id'])?>">
                    <button type="submit">Approve</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </main>
</body></html>
