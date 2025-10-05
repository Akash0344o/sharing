<?php
// admin/tournaments.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = "Invalid CSRF token.";
    } else {
        $title = sanitize_input($_POST['title'] ?? '');
        $desc = substr(sanitize_input($_POST['description'] ?? ''), 0, 4000);
        $slug = create_slug($title);
        // ensure unique slug
        $i = 0; $base = $slug;
        while ($pdo->prepare("SELECT id FROM tournaments WHERE slug = ?")->execute([$slug]) && $pdo->prepare("SELECT id FROM tournaments WHERE slug = ?")->fetch()) {
            $i++; $slug = $base . '-' . $i;
        }
        $stmt = $pdo->prepare("INSERT INTO tournaments (title, slug, description, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $desc, $_POST['start_date'] ?: null, $_POST['end_date'] ?: null]);
        $msg = "Tournament created.";
    }
}

// list tournaments
$rows = $pdo->query("SELECT * FROM tournaments ORDER BY start_date DESC")->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Manage Tournaments</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1>Tournaments</h1>
    <?php if ($msg): ?><div class="success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

    <section>
      <h2>Create Tournament</h2>
      <form method="post" action="/admin/tournaments.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
        <!-- changed here -->
        <!-- csrf_field() -->
        <label>Title<input name="title" required></label>
        <label>Description<textarea name="description"></textarea></label>
        <label>Start date<input type="date" name="start_date"></label>
        <label>End date<input type="date" name="end_date"></label>
        <button type="submit">Create</button>
      </form>
    </section>

    <section>
      <h2>Existing Tournaments</h2>
      <table>
        <thead><tr><th>Title</th><th>Dates</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?=htmlspecialchars($r['title'])?></td>
            <td><?=htmlspecialchars($r['start_date'])?> — <?=htmlspecialchars($r['end_date'])?></td>
            <td><a href="/tournament.php?slug=<?=urlencode($r['slug'])?>" target="_blank">View</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>
