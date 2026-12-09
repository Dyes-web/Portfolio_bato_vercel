
<?php
$page_title = "My Resume | Jezrel Bato";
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
            <a href="resume.php" class="nav-link active"><span>▤</span> My Resume</a>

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
                <p class="breadcrumb">PROFILE / MY RESUME</p>
                <h2>My Resume</h2>
            </div>

            <div class="profile">
                <div class="profile-avatar">J</div>
                <div>
                    <strong>Jezrel Bato</strong>
                    <small>BSIT Student</small>
                </div>
            </div>
        </header>

        <section class="content">

            <!-- PROFILE INTRODUCTION -->
            <section class="resume-hero">

                <div class="resume-avatar">
                    <img src="assets/images/profile.webp"
                         alt="Jezrel Bato profile photo">
                </div>

                <div class="resume-hero-text">
                    <span class="eyebrow">CURRICULUM VITAE</span>
                    <h1>JEZREL BATO</h1>
                    <h3>BS Information Technology Student</h3>

                    <p>
                        A third-year Bachelor of Science in Information
                        Technology student with academic experience in
                        web development, database management, programming,
                        networking, and basic electronics projects.
                        Motivated to develop technical knowledge and
                        practical problem-solving skills.
                    </p>

                    <div class="resume-contact">
                        <span>✉ jezrel.bato@hcdc.edu.ph</span>
                        <span>⌖ Davao City, Philippines</span>
                    </div>
                </div>

            </section>

            <!-- EDUCATION -->
            <section class="resume-section">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">ACADEMIC BACKGROUND</span>
                        <h2>Education</h2>
                    </div>
                </div>

                <div class="resume-timeline">

                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <span class="resume-date">PRESENT · 3RD YEAR</span>
                        <h3>Bachelor of Science in Information Technology</h3>
                        <p>Holy Cross of Davao College</p>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <span class="resume-date">GRADUATED 2024</span>
                        <h3>Senior High School</h3>
                        <p>Holy Cross College of Calinan</p>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <h3>Junior High School</h3>
                        <p>Wangan National High School</p>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <h3>Elementary</h3>
                        <p>Wangan Elementary School</p>
                    </div>

                </div>

            </section>

            <!-- TECHNICAL SKILLS -->
            <section class="resume-section">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">TECHNICAL COMPETENCIES</span>
                        <h2>Technical Skills</h2>
                    </div>
                </div>

                <div class="resume-skills-grid">

                    <?php
                    $skills = [
                        "HTML" => 85,
                        "CSS" => 78,
                        "JavaScript" => 65,
                        "PHP" => 72,
                        "MySQL" => 68,
                        "Python" => 55,
                        "Java" => 48,
                        "Networking" => 63,
                        "Arduino" => 58
                    ];

                    foreach ($skills as $skill => $percentage):
                    ?>

                    <div class="resume-skill">
                        <div class="skill-heading">
                            <strong><?php echo htmlspecialchars($skill); ?></strong>
                            <span><?php echo $percentage; ?>%</span>
                        </div>

                        <div class="skill-track">
                            <div class="skill-progress"
                                 style="width: <?php echo $percentage; ?>%;">
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>

                </div>

                <p class="resume-disclaimer">
                    Skill percentages are initial self-assessment estimates
                    and may be adjusted to reflect actual proficiency.
                </p>

            </section>

            <!-- WORK EXPERIENCE -->
            <section class="resume-section">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">PROFESSIONAL EXPERIENCE</span>
                        <h2>Work Experience</h2>
                    </div>
                </div>

                <div class="resume-experience-card">

                    <div class="experience-top">
                        <div>
                            <h3>Waiter (On-Call)</h3>
                            <p>Davao Bamboo Sanctuary</p>
                            <span>Calinan, Davao City</span>
                        </div>

                        <span class="experience-duration">
                            2025 · Approximately 4 Months
                        </span>
                    </div>

                    <ul>
                        <li>Assisted guests and provided courteous customer service.</li>
                        <li>Took and served customer orders.</li>
                        <li>Helped maintain cleanliness and organization of the dining area.</li>
                        <li>Practiced communication, teamwork, and time-management skills.</li>
                    </ul>

                </div>

            </section>

            <!-- PROJECTS -->
            <section class="resume-section">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">ACADEMIC WORK</span>
                        <h2>Projects</h2>
                    </div>
                </div>

                <div class="resume-project-grid">

                    <div class="resume-project-card">
                        <span class="project-number">01</span>
                        <h3>Student Attendance System</h3>
                        <p>
                            An academic system project focused on student
                            attendance management and QR-based attendance.
                        </p>
                        <span class="project-tech">PHP · MySQL · QR Code</span>
                    </div>

                    <div class="resume-project-card">
                        <span class="project-number">02</span>
                        <h3>Student Enrollment Management System</h3>
                        <p>
                            An enrollment system project designed to
                            organize student registration and enrollment
                            records.
                        </p>
                        <span class="project-tech">PHP · MySQL</span>
                    </div>

                    <div class="resume-project-card">
                        <span class="project-number">03</span>
                        <h3>Automated Network CRUD</h3>
                        <p>
                            A network automation academic project involving
                            device management operations through Python
                            and Netmiko.
                        </p>
                        <span class="project-tech">Python · Netmiko · SSH</span>
                    </div>

                    <div class="resume-project-card">
                        <span class="project-number">04</span>
                        <h3>Arduino Rain Detection / Sliding Roof</h3>
                        <p>
                            A prototype project designed to detect rain
                            and automatically move a protective roof
                            using a sensor and servo motor.
                        </p>
                        <span class="project-tech">Arduino · Rain Sensor · Servo</span>
                    </div>

                </div>

            </section>

            <!-- PERSONAL SKILLS -->
            <section class="resume-section">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">PERSONAL QUALITIES</span>
                        <h2>Personal Skills</h2>
                    </div>
                </div>

                <div class="personal-skills">
                    <span>Communication</span>
                    <span>Teamwork</span>
                    <span>Problem-Solving</span>
                    <span>Time Management</span>
                    <span>Adaptability</span>
                    <span>Willingness to Learn</span>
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
