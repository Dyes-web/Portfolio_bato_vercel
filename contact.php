<?php
$page_title = "Contact | Jezrel Bato Portfolio";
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
            <a href="home.php" class="nav-link"><span>⌂</span> Home</a>
            <a href="about.php" class="nav-link"><span>○</span> About Me</a>

            <div class="nav-label">MY JOURNEY</div>
            <a href="destination.php" class="nav-link"><span>⌖</span> Destination</a>
            <a href="journal.php" class="nav-link"><span>▤</span> Journal</a>
            <a href="achievements.php" class="nav-link"><span>✧</span> Achievements</a>
            <a href="gallery.php" class="nav-link"><span>▧</span> Gallery</a>
            <a href="reflection.php" class="nav-link"><span>✎</span> Reflection</a>

            <div class="nav-label">OTHERS</div>
            <a href="contact.php" class="nav-link active"><span>✉</span> Contact</a>
        </nav>

        <div class="sidebar-footer">
            <div class="footer-line"></div>
            <p>MY EDUCATIONAL TOUR</p>
            <span>Discover. Experience. Learn.</span>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">OTHERS / CONTACT</p>
                <h2>Contact Me</h2>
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

            <section class="home-closing">
                <div>
                    <span class="eyebrow">GET IN TOUCH</span>
                    <h2>Let's Connect.</h2>
                    <p>
                        Thank you for exploring my educational tour portfolio.
                        Feel free to reach out if you want to know more about
                        my experiences and journey in Davao City.
                    </p>
                </div>
            </section>

            <section class="home-intro">
                <div class="intro-heading">
                    <span class="eyebrow">CONTACT INFORMATION</span>
                    <h2>Get to Know Me</h2>
                </div>

                <p>
                    I welcome opportunities to connect, share experiences,
                    and learn from other people.
                </p>
            </section>

            <section class="home-featured">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">MY Telephone number:</span>
                        <h2>09949105200</h2>
                    </div>
                </div>

                <div class="featured-grid">

                    <!-- EMAIL -->
                    <div class="featured-card">
                        <span class="featured-icon">✉</span>
                        <h3>Email</h3>
                        <p>
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=jezrel.bato%40hcdc.edu.ph"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="contact-link">
                                jezrel.bato@hcdc.edu.ph
                            </a>
                        </p>
                    </div>

                    <!-- LOCATION -->
                    <div class="featured-card">
                        <span class="featured-icon">⌖</span>
                        <h3>Location</h3>
                        <p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Purok%203%2C%20Wangan%2C%20Calinan%2C%20Davao%20City"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="contact-link">
                                Purok 3, Wangan, Calinan, Davao City
                            </a>
                        </p>
                    </div>

                    <!-- PORTFOLIO OWNER -->
                    <div class="featured-card">
                        <span class="featured-icon">♙</span>
                        <h3>Portfolio Owner</h3>
                        <p>Jezrel Bato</p>
                    </div>

                </div>
            </section>

            <footer class="page-footer">
                © 2026 Jezrel Bato | Educational Tour Portfolio
            </footer>

        </section>
    </main>
</div>

</body>
</html>
