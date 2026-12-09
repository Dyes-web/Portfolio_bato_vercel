
<?php
$page_title = "Home | Jezrel Bato Portfolio";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">J</div>
            <div>
                <h2>JEZREL BATO</h2>
                <span>EDUCATIONAL TOUR</span>
            </div>
        </div>

        <div class="nav-label">MAIN MENU</div>

        <nav class="navigation">
            <a href="dashboard.php" class="nav-link"><span>▦</span> Dashboard</a>
            <a href="home.php" class="nav-link active"><span>⌂</span> Home</a>
            <a href="about.php" class="nav-link"><span>○</span> About Me</a>

            <div class="nav-label">MY JOURNEY</div>

            <a href="destination.php" class="nav-link"><span>⌖</span> Destination</a>
            <a href="journal.php" class="nav-link"><span>▤</span> Journal</a>
            <a href="achievements.php" class="nav-link"><span>✧</span> Achievements</a>
            <a href="gallery.php" class="nav-link"><span>▧</span> Gallery</a>
            <a href="reflection.php" class="nav-link"><span>✎</span> Reflection</a>

            <div class="nav-label">OTHERS</div>

            <a href="contact.php" class="nav-link"><span>✉</span> Contact</a>
        </nav>

        <div class="sidebar-footer">
            <div class="footer-line"></div>
            <p>MY EDUCATIONAL TOUR</p>
            <span>Discover. Experience. Learn.</span>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">MAIN MENU / HOME</p>
                <h2>Home</h2>
            </div>

            <div class="profile">
                <div class="profile-avatar">J</div>
                <div>
                    <strong>Jezrel Bato</strong>
                    <small>Portfolio Owner</small>
                </div>
            </div>
        </header>

        <section class="content">

            <!-- HERO -->
            <section class="home-hero">

                <div class="home-hero-content">
                    <span class="eyebrow">MY EDUCATIONAL TOUR PORTFOLIO</span>

                    <h1>
                        Discovering<br>
                        <span>Davao City.</span>
                    </h1>

                    <p>
                        A journey of exploration, learning, and unforgettable
                        experiences. Welcome to my personal documentation
                        of my educational tour in Davao City.
                    </p>

                    <div class="home-buttons">
                        <a href="destination.php" class="primary-btn">
                            Explore Destinations →
                        </a>

                        <a href="about.php" class="secondary-btn">
                            About Me
                        </a>
                    </div>
                </div>

                <div class="home-hero-image">
                    <img
                        src="assets/images/tour15.jpg"
                        alt="VITRO Davao Educational Tour"
                        class="home-hero-photo"
                    >

                    <div class="home-image-overlay">
                        <span>EXPLORE • DISCOVER • LEARN</span>
                        <h2>VITRO Davao</h2>
                        <p>Davao City, Philippines</p>
                    </div>
                </div>

            </section>

            <!-- INTRODUCTION -->
            <section class="home-intro">
                <div class="intro-heading">
                    <span class="eyebrow">THE JOURNEY BEGINS</span>
                    <h2>More Than Just a Trip</h2>
                </div>

                <p>
                    Educational tours provide opportunities to discover
                    new places, gain practical knowledge, and understand
                    the world beyond the classroom. Through this portfolio,
                    I share my experiences, observations, and lessons
                    throughout my journey in Davao City.
                </p>
            </section>

            <!-- FEATURED SECTIONS -->
            <section class="home-featured">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">EXPLORE MY PORTFOLIO</span>
                        <h2>Discover My Journey</h2>
                    </div>
                    <p>Explore the different parts of my experience.</p>
                </div>

                <div class="featured-grid">

                    <a href="destination.php" class="featured-card">
                        <div class="featured-number">01</div>
                        <span class="featured-icon">⌖</span>
                        <h3>Destinations</h3>
                        <p>Discover the places included in my educational tour.</p>
                        <span class="featured-link">Explore →</span>
                    </a>

                    <a href="journal.php" class="featured-card">
                        <div class="featured-number">02</div>
                        <span class="featured-icon">▤</span>
                        <h3>Travel Journal</h3>
                        <p>Read my experiences, stories, and daily observations.</p>
                        <span class="featured-link">Read Journal →</span>
                    </a>

                    <a href="gallery.php" class="featured-card">
                        <div class="featured-number">03</div>
                        <span class="featured-icon">▧</span>
                        <h3>Photo Gallery</h3>
                        <p>View the photographs and memories from my journey.</p>
                        <span class="featured-link">View Gallery →</span>
                    </a>

                </div>
            </section>

            <!-- CLOSING -->
            <section class="home-closing">
                <div>
                    <span class="eyebrow">EVERY EXPERIENCE MATTERS</span>
                    <h2>Learning Through Every Journey.</h2>
                    <p>
                        Every destination has a story, and every experience
                        brings a new lesson worth remembering.
                    </p>
                </div>

                <a href="reflection.php" class="primary-btn">
                    Read My Reflection →
                </a>
            </section>

            <footer class="page-footer">
                © 2026 Jezrel Bato | Educational Tour Portfolio
            </footer>

        </section>
    </main>
</div>

</body>
</html>
