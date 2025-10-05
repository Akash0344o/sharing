<?php
// public/register.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

session_start();

$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] === 'club' ? 'club' : 'player';
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');

    if (!$email) $errors[] = "Valid email required.";
    if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters.";
    if (empty($name)) $errors[] = "Name is required.";
    if (!preg_match('/^[0-9]{8,15}$/', $whatsapp)) $errors[] = "WhatsApp number required (digits only).";

    if (empty($errors)) {
        // check existing
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        } else {
            // create user with unverified status
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $otp = generate_otp();
            $otp_expires = date('Y-m-d H:i:s', time() + 60 * (require __DIR__ . '/../includes/config.php')['otp_expiry']); // load config? we'll just use 10 mins default
            // but keep simple: 10 minutes
            $otp_expires = date('Y-m-d H:i:s', time() + 600);

            $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, role, name, whatsapp, otp_code, otp_expires, email_verified, whatsapp_verified, approved, slug) VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0, ?, ?)");
            $approved = ($role === 'player') ? 1 : 0; // players auto-approved, clubs require admin approval
            $slug = ($role === 'club') ? create_slug($name) : null;
            $stmt->execute([$email, $password_hash, $role, $name, $whatsapp, $otp, $otp_expires, $approved, $slug]);
            $user_id = $pdo->lastInsertId();

            // send email verification token (simple token = base64(user_id:random))
            $token = base64_encode($user_id . ':' . bin2hex(random_bytes(8)));
            // store token temporarily in session or DB; for demo we store in users table email_verification_token (not in schema) -> we'll use session
            $_SESSION['email_verification_token'] = $token;
            $_SESSION['email_user_id'] = $user_id;

            // send email (placeholder)
            send_email_verification($email, $token);

            // send whatsapp OTP (placeholder) - integrate with real provider
            send_whatsapp_otp_placeholder($whatsapp, $otp);

            $_SESSION['pending_user_id'] = $user_id;
            $success = "Registered. Please verify your email and enter the WhatsApp OTP sent to $whatsapp. For clubs, admin approval is required before full access.";
            // Optionally redirect to OTP verification page
            header('Location: verify_otp.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" type="image/logo" href="images/logo.png">
    <meta name="theme-color" content="#ff9900">
    <title>Bengal Pes Federation | eFootball Federation of India</title>
    <meta name="title" content="Bengal PES Federation | eFootball Tournaments & Community">
    <meta name="description" content="Join Bengal PES Federation for the latest eFootball news, rankings, tournaments, and community events. Compete, connect, and celebrate the sport you love.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://bengalpesfederation.com/">
    <meta property="og:title" content="Bengal PES Federation | eFootball Federation of India">
    <meta property="og:description" content="Join Bengal PES Federation for the latest eFootball news, rankings, tournaments, and community events.">
    <meta property="og:image" content="https://images.unsplash.com/photo-1592179909898-602d394ae6b8?auto=format&fit=crop&w=1200&q=80">
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://bengalpesfederation.com/">
    <meta property="twitter:title" content="Bengal PES Federation | eFootball Federation of India">
    <meta property="twitter:description" content="Join Bengal PES Federation for the latest eFootball news, rankings, tournaments, and community events.">
    <meta property="twitter:image" content="https://images.unsplash.com/photo-1592179909898-602d394ae6b8?auto=format&fit=crop&w=1200&q=80">
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-HNCB22M897"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-HNCB22M897');
    </script>
</head>
<body>
    <header>
    <div class="top-header">
        <div class="logo">
            <img src="images/logo.png" class="logo-image" alt="BPF Logo">
        </div>

        <div class="title">
            <h1>BENGAL PES FEDERATION</h1>
        </div>

        <div class="search">
            <input type="text" placeholder="Search...">
            <button onclick="searchPage()">Search</button>
        </div>
        
        <!--<div class="login">
                 <a href="auth-system/login.html">Login</a>
            </div>-->
    </div>

    <div class="navbar">
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="subscription.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="teams.php"><i class="fas fa-users"></i> Teams</a></li>
                <li><a href="ranking.php"><i class="fas fa-trophy"></i> Ranking</a></li>
                <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                <li><a href="tournaments.php"><i class="fas fa-gamepad"></i> Tournaments</a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> About</a></li>

            </ul>
        </nav>
    </div>
    <div class="slogan">
        <h1>Bengal Pes Federation</h1>
        <p>Welcome to the Bengal Pes Federation</p>
        <p>The Ultimate Destination for Efootball players</p>
    </div>
</header> 
<main class="container">
    <h1>Register</h1>
    <?php if ($errors): ?>
      <div class="errors"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" action="/register.php">
      <label>Role
        <select name="role">
          <option value="player">Player</option>
          <option value="club">Club</option>
        </select>
      </label>
      <label>Name<input name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"></label>
      <label>Email<input name="email" type="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
      <label>WhatsApp (digits only)<input name="whatsapp" required value="<?= htmlspecialchars($_POST['whatsapp'] ?? '') ?>"></label>
      <label>Password<input name="password" type="password" required></label>

      <button type="submit">Register</button>
    </form>

    <p>Or <a href="/login.php">Login</a>. Social login: [placeholder buttons]</p>
  </main>
<footer class="footer">
    <div class="social-media">
        <a href="https://www.facebook.com/profile.php?id=100088981903490"><i class="fab fa-facebook-f"></i></a>
        <a href="https://discord.gg/3HgCJGzm"><i class="fab fa-discord"></i></a>
        <a href="https://www.instagram.com/bengal_pes_federation_official?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="fab fa-instagram"></i></a>
        <a href="https://x.com/Bengalpesfed"><i class="fab fa-twitter"></i></a>
        <a href="https://chat.whatsapp.com/CLOFGx6BEOzEeHEv7LJa5N"><i class="fab fa-whatsapp"></i></a>
    </div>

    <div class="footer-links">
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Service</a>
        <a href="sitemap.php">Sitemap</a>
    </div>

    <p class="footer-text">© 2023 <span class="brand-name">Bengal PES Federation</span>. All rights reserved.</p>
    <p class="footer-text">Designed by <a href="https://akash0344o.github.io/nexarion/" class="akash"><span class="designer">Akash</span></a></p>
</footer>
     <div class="ad-space">
            AD SPACE AVAILABLE
        </div>
    <div id="cookie-banner" class="cookie-banner">
      <p>This website uses cookies to ensure you get the best experience.</p>
      <button onclick="acceptCookies()" class="btn-glow">Got it!</button>
    </div>

    <script>

         const currentPage = location.pathname.split('/').pop();
        document.querySelector(`a[href="${currentPage}"]`).classList.add('active');

      function acceptCookies() {
        document.getElementById('cookie-banner').style.display = 'none';
        localStorage.setItem('cookieAccepted', 'true');
      }
      // Add reject option
        function rejectCookies() {
            localStorage.setItem('cookieRejected', 'true');
            document.getElementById('cookie-banner').style.display = 'none';
        }
      window.onload = () => {
        if (!localStorage.getItem('cookieAccepted')) {
          document.getElementById('cookie-banner').style.display = 'flex';
        }
      };
      
    

    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
