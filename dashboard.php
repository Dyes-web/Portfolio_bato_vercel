
<?php
$page_title = "Dashboard | My Portfolio";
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
            <div class="brand-icon">P</div>
            <div>
                <h2>PORTFOLIO</h2>
                <span>EDUCATIONAL TOUR</span>
            </div>
        </div>

        <div class="nav-label">MAIN MENU</div>

        <nav class="navigation">
            <a href="dashboard.php" class="nav-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="home.php" class="nav-link">
                <span>⌂</span> Home
            </a>

            <a href="about.php" class="nav-link">
                <span>○</span> About Me
            </a>

            <div class="nav-label">MY JOURNEY</div>

            <a href="destination.php" class="nav-link">
                <span>⌖</span> Destination
            </a>

            <a href="journal.php" class="nav-link">
                <span>▤</span> Journal
            </a>

            <a href="achievements.php" class="nav-link">
                <span>✧</span> Achievements
            </a>

            <a href="gallery.php" class="nav-link">
                <span>▧</span> Gallery
            </a>

            <a href="reflection.php" class="nav-link">
                <span>✎</span> Reflection
            </a>

            <div class="nav-label">OTHERS</div>

            <a href="contact.php" class="nav-link">
                <span>✉</span> Contact
            </a>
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
                <p class="breadcrumb">OVERVIEW / DASHBOARD</p>
                <h2>Dashboard</h2>
            </div>

            <div class="profile">
                <div class="profile-avatar">S</div>
                <div>
                    <strong>Student Portfolio</strong>
                    <small>Educational Tour</small>
                </div>
            </div>
        </header>

        <section class="content">

            <!-- WELCOME BANNER -->
            <div class="welcome-banner">
                <div class="welcome-text">
                    <span class="eyebrow">MY PERSONAL PORTFOLIO</span>
                    <h1>Welcome to My<br>Educational Tour Journey.</h1>
                    <p>
                        Explore my experiences, destinations, memories,
                        and learning journey throughout my educational tour.
                    </p>

                    <a href="home.php" class="primary-btn">
                        Explore My Portfolio →
                    </a>
                </div>

                <div class="welcome-decoration">
                    <div class="circle circle-one"></div>
                    <div class="circle circle-two"></div>
                    <span>EXPLORE<br>THE WORLD</span>
                </div>
            </div>

            <!-- PORTFOLIO OVERVIEW -->
            <div class="section-heading">
                <div>
                    <span class="eyebrow">PORTFOLIO OVERVIEW</span>
                    <h2>My Journey at a Glance</h2>
                </div>
                <p>A collection of my educational experiences.</p>
            </div>

            <!-- INTERACTIVE CARDS -->
            <div class="stats-grid">

                <a href="destination.php" class="stat-card stat-card-link">
                    <div class="stat-icon">⌖</div>
                    <h3>Destinations</h3>
                    <strong>My Tour</strong>
                    <p>Places I explored</p>
                    <span class="stat-arrow">Explore Destination →</span>
                </a>

                <a href="journal.php" class="stat-card stat-card-link">
                    <div class="stat-icon">▤</div>
                    <h3>Journal Entries</h3>
                    <strong>My Stories</strong>
                    <p>Experiences and lessons</p>
                    <span class="stat-arrow">Read My Stories →</span>
                </a>

                <a href="achievements.php" class="stat-card stat-card-link">
                    <div class="stat-icon">✧</div>
                    <h3>Achievements</h3>
                    <strong>My Certificates</strong>
                    <p>Milestones and awards</p>
                    <span class="stat-arrow">View Certificate →</span>
                </a>

                <a href="gallery.php" class="stat-card stat-card-link">
                    <div class="stat-icon">▧</div>
                    <h3>Photo Gallery</h3>
                    <strong>My Memories</strong>
                    <p>Captured moments</p>
                    <span class="stat-arrow">View Memories →</span>
                </a>

            </div>

            <!-- BOTTOM SECTION -->
            <div class="bottom-section">

                <div class="info-card">
                    <span class="eyebrow">THE PURPOSE</span>
                    <h2>Learning Beyond the Classroom</h2>
                    <p>
                        This portfolio documents my educational tour,
                        highlighting the places I visited, knowledge I gained,
                        and memories I created along the way.
                    </p>
                    <a href="about.php" class="text-link">
                        Learn More About Me →
                    </a>
                </div>

                <div class="quote-card">
                    <span class="quote-mark">“</span>
                    <h2>Every journey is an opportunity to learn something new.</h2>
                    <p>MY EDUCATIONAL TOUR EXPERIENCE</p>
                </div>

            </div>

            <footer class="page-footer">
                © 2026 My Online Portfolio. All Rights Reserved.
            </footer>

        </section>
    </main>

</div>

</body>
</html>
