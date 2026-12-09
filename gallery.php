
<?php
$page_title = "Gallery | Jezrel Bato Portfolio";

$photos = [
    ["tour1.jpg", "Buffet Experience", "Technology Visit"],
    ["tour2.jpg", "Jairosoft JIT", "Company Visit"],
    ["tour3.jpg", "Group Memories", "Educational Tour"],
    ["tour4.jpg", "First Ride indabas", "Group Bonding"],
    ["tour5.jpg", "Tour Bus", "Group Bonding"],
    ["tour6.jpg", "with classmate", "Company Visit"],
    ["tour7.jpg", "Vitro Wabad", "Company Visit"],
    ["tour8.jpg", "Tour Memories", "Group Experience"],
    ["tour9.jpg", "JAIROSOFT", "Technology Visit"],
    ["tour10.jpg", "Educational Tour", "Group Memories"],
    ["tour11.jpg", "Jairosoft JIT", "Company Visit"],
    ["tour13.jpg", "Tour Portrait", "Personal Memory"],
    ["tour14.jpg", "JAIROSOFT", "Technonolgy Visit"],
    ["tour15.jpg", "Vitro Davao", "Technology Visit"]
];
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
            <a href="dashboard.php" class="nav-link">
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

            <a href="gallery.php" class="nav-link active">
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
                <p class="breadcrumb">MY JOURNEY / GALLERY</p>
                <h2>Photo Gallery</h2>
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

            <!-- GALLERY HERO -->
            <section class="gallery-hero">

                <span class="eyebrow">MY EDUCATIONAL TOUR MEMORIES</span>

                <h1>
                    Moments Worth<br>
                    <span>Remembering.</span>
                </h1>

                <p>
                    A collection of photographs capturing my experiences,
                    discoveries, friendships, and unforgettable moments
                    during my educational tour in Davao City.
                </p>

                <div class="gallery-hero-info">
                    <span>EXPLORE</span>
                    <span>CAPTURE</span>
                    <span>REMEMBER</span>
                </div>

            </section>

            <!-- GALLERY INTRO -->
            <section class="gallery-intro">

                <div>
                    <span class="eyebrow">CAPTURED MEMORIES</span>
                    <h2>My Journey in Pictures</h2>
                </div>

                <p>
                    Every photograph represents a special moment
                    from the educational tour. From company visits
                    to group activities, these memories remind me
                    of the things I experienced and learned.
                </p>

            </section>

            <!-- PHOTO GRID -->
            <section class="gallery-section">

                <div class="gallery-heading">
                    <div>
                        <span class="eyebrow">PHOTO COLLECTION</span>
                        <h2>Explore My Memories</h2>
                    </div>

                    <span class="gallery-count">
                        <?php echo count($photos); ?> PHOTOS
                    </span>
                </div>

                <div class="gallery-grid">

                    <?php foreach ($photos as $index => $photo): ?>

                        <div class="gallery-card">

                            <button
                                type="button"
                                class="gallery-image-button"
                                onclick="openLightbox(
                                    'assets/images/<?php echo $photo[0]; ?>',
                                    '<?php echo htmlspecialchars($photo[1], ENT_QUOTES); ?>'
                                )"
                            >
                                <img
                                    src="assets/images/<?php echo $photo[0]; ?>"
                                    alt="<?php echo htmlspecialchars($photo[1]); ?>"
                                    loading="lazy"
                                >

                                <span class="gallery-overlay">
                                    <span>VIEW PHOTO ↗</span>
                                </span>
                            </button>

                            <div class="gallery-card-info">
                                <span class="gallery-category">
                                    <?php echo htmlspecialchars($photo[2]); ?>
                                </span>

                                <h3>
                                    <?php echo htmlspecialchars($photo[1]); ?>
                                </h3>

                                <span class="gallery-number">
                                    PHOTO <?php echo str_pad($index + 1, 2, "0", STR_PAD_LEFT); ?>
                                </span>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- CLOSING -->
            <section class="gallery-closing">

                <span class="eyebrow">MEMORIES THAT LAST</span>

                <h2>Every Picture Tells a Story.</h2>

                <p>
                    These photographs are more than just memories.
                    They represent the experiences, lessons, and
                    friendships that made my educational tour meaningful.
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

<!-- LIGHTBOX -->
<div class="gallery-lightbox" id="galleryLightbox">

    <button class="lightbox-close" onclick="closeLightbox()">
        &times;
    </button>

    <div class="lightbox-content">
        <img id="lightboxImage" src="" alt="Selected tour photograph">
        <h3 id="lightboxTitle"></h3>
    </div>

</div>

<script>
function openLightbox(image, title) {
    document.getElementById("galleryLightbox").classList.add("show");
    document.getElementById("lightboxImage").src = image;
    document.getElementById("lightboxTitle").textContent = title;
}

function closeLightbox() {
    document.getElementById("galleryLightbox").classList.remove("show");
}

document.getElementById("galleryLightbox").addEventListener("click", function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

document.addEventListener("keydown", function(e) {
    if (e.key === "Escape") {
        closeLightbox();
    }
});
</script>

</body>
</html>
