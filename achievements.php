
<?php
$page_title = "Achievements | Jezrel Bato Portfolio";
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
            <a href="home.php" class="nav-link"><span>⌂</span> Home</a>
            <a href="about.php" class="nav-link"><span>○</span> About Me</a>

            <div class="nav-label">MY JOURNEY</div>

            <a href="destination.php" class="nav-link"><span>⌖</span> Destination</a>
            <a href="journal.php" class="nav-link"><span>▤</span> Journal</a>
            <a href="achievements.php" class="nav-link active"><span>✧</span> Achievements</a>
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
                <p class="breadcrumb">MY JOURNEY / ACHIEVEMENTS</p>
                <h2>Achievements</h2>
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
            <section class="achievement-hero">
                <span class="eyebrow">MILESTONES AND RECOGNITION</span>

                <h1>
                    Every Achievement<br>
                    <span>Marks a New Beginning.</span>
                </h1>

                <p>
                    A collection of milestones, certificates, and
                    meaningful accomplishments from my educational
                    journey and experiences in Davao City.
                </p>
            </section>

            <!-- INTRODUCTION -->
            <section class="achievement-intro">

                <div>
                    <span class="eyebrow">MY PROGRESS</span>
                    <h2>Learning Beyond the Classroom</h2>
                </div>

                <p>
                    Every activity and experience during the educational
                    tour helped me develop new knowledge, improve my
                    understanding, and appreciate the importance of
                    continuous learning.
                </p>

            </section>

            <!-- ACHIEVEMENT CARDS -->
            <section class="achievement-section">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">PERSONAL MILESTONES</span>
                        <h2>My Learning Highlights</h2>
                    </div>
                </div>

                <div class="achievement-grid">

                    <div class="achievement-card">
                        <div class="achievement-icon">01</div>
                        <span class="achievement-label">TECHNOLOGY</span>
                        <h3>Industry Exposure</h3>
                        <p>
                            Gained exposure to a professional technology
                            environment through the educational tour.
                        </p>
                    </div>

                    <div class="achievement-card">
                        <div class="achievement-icon">02</div>
                        <span class="achievement-label">EDUCATION</span>
                        <h3>Practical Learning</h3>
                        <p>
                            Experienced learning opportunities outside
                            the traditional classroom setting.
                        </p>
                    </div>

                    <div class="achievement-card">
                        <div class="achievement-icon">03</div>
                        <span class="achievement-label">PERSONAL GROWTH</span>
                        <h3>New Experiences</h3>
                        <p>
                            Developed appreciation for teamwork,
                            exploration, and learning through experience.
                        </p>
                    </div>

                </div>

            </section>

            <!-- CERTIFICATE -->
            <section class="certificate-section">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">DOCUMENTATION</span>
                        <h2>My Certificate</h2>
                    </div>
                </div>

                <div class="certificate-display">

                    <div class="certificate-image-container">
                        <a href="assets/images/certificate.webp"
                           target="_blank"
                           rel="noopener noreferrer"
                           title="View Full Certificate">

                            <img
                                src="assets/images/certificate.webp"
                                alt="Certificate of Completion awarded to Jezrel A. Bato"
                                class="actual-certificate"
                            >

                        </a>

                        <p class="certificate-image-caption">
                            Click the certificate to view its full size.
                        </p>
                    </div>

                    <div class="certificate-details">

                        <span class="achievement-label">
                            EDUCATIONAL TOUR
                        </span>

                        <h3>Certificate of Completion</h3>

                        <p>
                            Awarded to <strong>Jezrel A. Bato</strong>
                            for successfully completing the Educational
                            Tour in Davao on November 25, 2026.
                        </p>

                        <div class="certificate-meta">
                            <span>ORGANIZER</span>
                            <strong>World of Adventures Travel and Tours</strong>
                        </div>

                        <div class="certificate-meta">
                            <span>DATE COMPLETED</span>
                            <strong>November 25, 2026</strong>
                        </div>

                        <div class="certificate-meta">
                            <span>LOCATION</span>
                            <strong>Davao City, Philippines</strong>
                        </div>

                        <a href="assets/images/certificate.webp"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="primary-btn certificate-button">
                            View Full Certificate →
                        </a>

                    </div>

                </div>

            </section>

            <!-- CLOSING -->
            <section class="achievement-closing">
                <span class="eyebrow">THE JOURNEY CONTINUES</span>
                <h2>Progress Is an Achievement Itself.</h2>

                <p>
                    Every lesson learned and every experience gained
                    contributes to becoming a better and more
                    knowledgeable individual.
                </p>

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
