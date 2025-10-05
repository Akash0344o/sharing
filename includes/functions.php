<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/db.php";

/* ===============================
   SECURITY HELPERS
================================*/
function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/* ===============================
   FILE UPLOAD HANDLER
================================*/
function handle_file_upload($file, $allowed_exts, $max_size, $upload_dir) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['status' => false, 'error' => 'Upload error'];
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_exts)) {
        return ['status' => false, 'error' => 'Invalid file type'];
    }
    if ($file['size'] > $max_size) {
        return ['status' => false, 'error' => 'File too large'];
    }
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $filename = uniqid() . "." . $ext;
    $target = rtrim($upload_dir, "/") . "/" . $filename;
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return ['status' => true, 'filename' => $filename];
    }
    return ['status' => false, 'error' => 'Upload failed'];
}

/* ===============================
   EMAIL (PHPMailer)
================================*/
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/../vendor/autoload.php";

function send_email($to, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        // SMTP config (replace with real credentials)
        $mail->isSMTP();
        $mail->Host = "smtp.example.com";
        $mail->SMTPAuth = true;
        $mail->Username = "your@email.com";
        $mail->Password = "yourpassword";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom("noreply@bengalpesfederation.com", "BPF");
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email error: " . $e->getMessage()); // log the error
        return false;
    }
}


/* ===============================
   CLUB APPROVAL
================================*/
function approve_club($club_id, $db) {
    $stmt = $db->prepare("UPDATE users SET approved=1 WHERE id=?");
    return $stmt->execute([$club_id]);
}

/* ===============================
   TOURNAMENTS
================================*/
function create_tournament($name, $desc, $db) {
    $stmt = $db->prepare("INSERT INTO tournaments (name, description) VALUES (?, ?)");
    $stmt->execute([$name, $desc]);
    return $db->lastInsertId();
}

/* ===============================
   FIXTURES & SCORES
================================*/
function create_fixture($tournament_id, $club1, $club2, $match_date, $db) {
    $stmt = $db->prepare("INSERT INTO fixtures (tournament_id, club1_id, club2_id, match_date) VALUES (?,?,?,?)");
    return $stmt->execute([$tournament_id, $club1, $club2, $match_date]);
}

function submit_score($fixture_id, $club_id, $score, $db) {
    $stmt = $db->prepare("INSERT INTO fixture_scores (fixture_id, club_id, score) VALUES (?,?,?)");
    return $stmt->execute([$fixture_id, $club_id, $score]);
}

function approve_score($score_id, $db) {
    $stmt = $db->prepare("UPDATE fixture_scores SET approved=1 WHERE id=?");
    $stmt->execute([$score_id]);

    // Check if both clubs submitted scores
    $stmt = $db->prepare("SELECT fixture_id FROM fixture_scores WHERE id=?");
    $stmt->execute([$score_id]);
    $fixture_id = $stmt->fetchColumn();

    $stmt = $db->prepare("SELECT * FROM fixture_scores WHERE fixture_id=? AND approved=1");
    $stmt->execute([$fixture_id]);
    $scores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($scores) == 2) {
        update_rankings($scores, $db);

        $stmt = $db->prepare("UPDATE fixtures SET status='completed' WHERE id=?");
        $stmt->execute([$fixture_id]);
    }
}

/* ===============================
   RANKINGS
================================*/
function update_rankings($scores, $db) {
    if (count($scores) != 2) return;

    $club1 = $scores[0];
    $club2 = $scores[1];

    $c1 = $club1['club_id'];
    $c2 = $club2['club_id'];
    $s1 = $club1['score'];
    $s2 = $club2['score'];

    // Ensure rows exist
    $db->prepare("INSERT IGNORE INTO rankings (club_id) VALUES (?)")->execute([$c1]);
    $db->prepare("INSERT IGNORE INTO rankings (club_id) VALUES (?)")->execute([$c2]);

    if ($s1 > $s2) {
        $db->prepare("UPDATE rankings SET wins=wins+1, points=points+3, goals_for=goals_for+?, goals_against=goals_against+? WHERE club_id=?")
            ->execute([$s1, $s2, $c1]);
        $db->prepare("UPDATE rankings SET losses=losses+1, goals_for=goals_for+?, goals_against=goals_against+? WHERE club_id=?")
            ->execute([$s2, $s1, $c2]);
    } elseif ($s2 > $s1) {
        $db->prepare("UPDATE rankings SET wins=wins+1, points=points+3, goals_for=goals_for+?, goals_against=goals_against+? WHERE club_id=?")
            ->execute([$s2, $s1, $c2]);
        $db->prepare("UPDATE rankings SET losses=losses+1, goals_for=goals_for+?, goals_against=goals_against+? WHERE club_id=?")
            ->execute([$s1, $s2, $c1]);
    } else {
        $db->prepare("UPDATE rankings SET draws=draws+1, points=points+1, goals_for=goals_for+?, goals_against=goals_against+? WHERE club_id=?")
            ->execute([$s1, $s2, $c1]);
        $db->prepare("UPDATE rankings SET draws=draws+1, points=points+1, goals_for=goals_for+?, goals_against=goals_against+? WHERE club_id=?")
            ->execute([$s2, $s1, $c2]);
    }
}

/* ===============================
   NEWS
================================*/
function post_news($title, $body, $image, $db) {
    $stmt = $db->prepare("INSERT INTO news (title, body, image) VALUES (?,?,?)");
    return $stmt->execute([$title, $body, $image]);
}

function get_news($db) {
    $stmt = $db->query("SELECT * FROM news ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* ===============================
   UTILITIES
================================*/
function get_clubs($db) {
    $stmt = $db->query("SELECT * FROM clubs");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_tournaments($db) {
    $stmt = $db->query("SELECT * FROM tournaments");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//newly added functions
function require_admin() {
    session_start();
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        // Redirect to login or show error
        header('Location: /login.php');
        exit();
    }
}

function create_slug($string) {
    $slug = strtolower(trim($string)); // Make lowercase, trim whitespace
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug); // Replace non-alphanumerics with hyphens
    $slug = preg_replace('/-+/', '-', $slug); // Replace multiple hyphens with a single hyphen
    $slug = trim($slug, '-'); // Remove leading/trailing hyphens
    return $slug;
}

function recalc_rankings($db) {
    // 1. Clear the rankings table
    $db->exec("TRUNCATE TABLE rankings");

    // 2. Get all completed fixtures and their scores
    $stmt = $db->query("SELECT club1_id, club2_id, score1, score2 FROM fixtures WHERE status='completed'");
    $fixtures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($fixtures as $fixture) {
        // Simulate submitting each result to your update_rankings function
        $scores = [
            ['club_id' => $fixture['club1_id'], 'score' => $fixture['score1']],
            ['club_id' => $fixture['club2_id'], 'score' => $fixture['score2']]
        ];
        update_rankings($scores, $db);
    }
}
