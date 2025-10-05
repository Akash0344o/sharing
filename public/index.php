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

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to Bengal PES Federation</h1>
        <p>The ultimate hub for eFootball fans, players, and tournaments.</p>
        <a href="register.html" class="hero-btn">Join Us Now</a>
    </div>
</section>


<main class="main-content-area">

  <section class="preview-section">
    <div class="preview-card">
      <h3>Latest News</h3>
      <p>Catch up on the latest events and updates in our Efootball Federation, including Tournament results and upcoming tournaments.</p>
      <a href="news.php" class="btn-glow">Read More</a>
    </div>
    <div class="preview-card">
      <h3>Presidential Election Result</h3>
      <p>Know Who is the New President of Bengal Pes Federation</p>
      <a href="result.php" class="btn-glow">Read More</a>
    </div>
    <div class="preview-card">
      <h3>Upcoming Tournaments</h3>
      <p>Ready to play? Check out the upcoming co-op and single-player PES tournaments and register your team now!</p>
      <a href="tournaments.php" class="btn-glow">Read More</a>
    </div>
    <div class="preview-card">
      <h3>INDIAN NATIONAL TEAM INFO</h3>
      <p>Check current all info about Indian eFootball National team.</p>
      <a href="coming.php" class="btn-glow">Click here</a>
    </div>
    <div class="preview-card">
      <h3>MEMORY LANE</h3>
      <p>Take a trip down memory lane with our highlights from past tournaments and events.</p>
      <a href="coming.php" class="btn-glow">Explore</a>
    </div>
  
    <!--
    <div class="preview-card">
      <h3>Fun Page</h3>
      <p>Bored? Not a problem check out the Fun page. (Note: Refreshed every month)</p>
      <a href="fun.php" class="btn-glow">Let's go</a>
    </div> -->
  </section>

  <section class="contact-us futuristic-card">
    <h3>Contact Us</h3>
    <form action="https://formspree.io/f/xzzvqbqj" method="POST">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>

      <label for="message">Message:</label>
      <textarea id="message" name="message" rows="5" required></textarea>

      <button type="submit" class="btn-glow">Send Message</button>
    </form>
  </section>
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
      
      
      // Initialize Bootstrap carousel
      //const carousel = new bootstrap.Carousel('#myCarousel')

    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="script.js"></script>

</body>
</html>