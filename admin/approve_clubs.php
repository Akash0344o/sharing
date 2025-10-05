<?php
// admin/approve_clubs.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin(); //changed here

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { // changed here
        $msg = "Invalid CSRF token.";
    } else {
        $action = $_POST['action'] ?? '';
        $user_id = intval($_POST['user_id'] ?? 0);
        if ($action === 'approve') {
            // approve user and create club entry if not exists
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE users SET approved = 1 WHERE id = ?")->execute([$user_id]);
            $u = $pdo->prepare("SELECT id, username FROM users WHERE id = ? LIMIT 1");
            $u->execute([$user_id]);
            $u = $u->fetch();
            $exists = $pdo->prepare("SELECT id FROM clubs WHERE user_id = ? LIMIT 1");
            $exists->execute([$user_id]);
            if (!$exists->fetch()) {
                $slug = create_slug($u['username'] ?? 'club-' . $user_id); //changed here slug creation
                $pdo->prepare("INSERT INTO clubs (user_id, name) VALUES (?, ?)")->execute([$user_id, $u['username']]);
                // update slug in users if you used user slug earlier
                $pdo->prepare("UPDATE users SET slug = ? WHERE id = ?")->execute([$slug, $user_id]);
            }
            $pdo->commit();
            $msg = "Club approved.";
        } elseif ($action === 'reject') {
            // delete user (or mark rejected)
            $pdo->prepare("DELETE FROM users WHERE id = ? AND role='club'")->execute([$user_id]);
            $msg = "Club registration rejected and removed.";
        }
    }
}

// fetch pending
$sth = $pdo->query("SELECT id, username, email, whatsapp, created_at FROM users WHERE role='club' AND approved = 0 ORDER BY created_at ASC");
$pending = $sth->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Approve Clubs</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
  <main class="container">
    <h1>Pending Club Registrations</h1>
    <?php if ($msg): ?><div class="success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <?php if (empty($pending)): ?>
      <p>No pending clubs.</p>
    <?php else: ?>
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>WhatsApp</th><th>Joined</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($pending as $p): ?>
          <tr>
            <td><?=intval($p['id'])?></td>
            <td><?=htmlspecialchars($p['username'])?></td>
            <td><?=htmlspecialchars($p['email'])?></td>
            <td><?=htmlspecialchars($p['whatsapp'])?></td>
            <td><?=htmlspecialchars($p['created_at'])?></td>
            <td>
              <form method="post" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>"> <!-- changed here -->
                <input type="hidden" name="user_id" value="<?=intval($p['id'])?>">
                <button name="action" value="approve">Approve</button>
              </form>
              <form method="post" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                 <!-- changed here upperline from <there is ?= csrf_token() ?> -->
                <input type="hidden" name="user_id" value="<?=intval($p['id'])?>">
                <button name="action" value="reject" onclick="return confirm('Reject and delete this registration?')">Reject</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>
