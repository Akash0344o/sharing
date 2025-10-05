<?php
// public/team.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$slug = $_GET['slug'] ?? null;
if (!$slug) {
    die("Club not specified.");
}
$stmt = $pdo->prepare("SELECT c.*, u.slug, u.email, u.name as owner_name FROM clubs c JOIN users u ON c.user_id = u.id WHERE u.slug = ? AND u.approved = 1 LIMIT 1");
$stmt->execute([$slug]);
$club = $stmt->fetch();
if (!$club) die("Club not found or not approved.");

$players = json_decode($club['players_json'] ?? '[]', true) ?: [];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title><?=htmlspecialchars($club['club_name'])?></title><link rel="stylesheet" href="/assets/css/style.css">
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
    <h1><?=htmlspecialchars($club['club_name'])?></h1>
    <img src="<?= $club['logo'] ? '/assets/uploads/' . htmlspecialchars($club['logo']) : '/assets/img/default_logo.png' ?>" alt="">
    <p><?=nl2br(htmlspecialchars($club['description']))?></p>

    <h2>Management</h2>
    <ul>
      <li>Manager: <?=htmlspecialchars($club['manager_name'])?> (<?=htmlspecialchars($club['manager_whatsapp'])?>)</li>
      <li>Captain: <?=htmlspecialchars($club['captain_name'])?> (<?=htmlspecialchars($club['captain_whatsapp'])?>)</li>
      <li>Vice: <?=htmlspecialchars($club['vice_name'])?> (<?=htmlspecialchars($club['vice_whatsapp'])?>)</li>
    </ul>

    <h2>Players</h2>
    <ul>
    <?php foreach ($players as $p): ?>
      <li><?=htmlspecialchars($p['name'])?> — In-game ID: <?=htmlspecialchars($p['ingame_id'] ?? '')?> — WhatsApp: <?=htmlspecialchars($p['whatsapp'] ?? '')?></li>
    <?php endforeach; ?>
    </ul>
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
