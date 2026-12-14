
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title) ?> | Our Portfolio</title>

    <link rel="stylesheet" href="<?= base_url('admin/assets/css/style.css') ?>">
</head>

<body>

<!-- NAVIGATION BAR -->
<header class="navbar">
    <div class="nav-container">

        <a href="<?= base_url('/') ?>" class="logo">
            <span class="logo-icon">P</span>
            <span>Portfolio<span class="logo-light">Team</span></span>
        </a>

        <nav>
            <a href="<?= base_url('/') ?>" class="active">Home</a>

            <a href="#about">About</a>

            <a href="<?= base_url('#contact') ?>">Contact</a>

            <a href="#school"
               target="_blank"
               rel="noopener noreferrer">
                Our School
            </a>

            <a href="<?= base_url('#developer') ?>">Developer Info</a>
        </nav>

    </div>
</header>


<main>

    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-content">

            <span class="eyebrow">
                CITY COLLEGE OF CALAPAN
            </span>

            <h1>
                Three Minds.<br>
                One <span>Creative Team.</span>
            </h1>

            <p>
                Welcome to our group portfolio. We are Information Systems
                students passionate about technology, creativity, and
                developing meaningful digital experiences.
            </p>

            <a href="#about" class="primary-btn">
                Meet Our Team <span>→</span>
            </a>

        </div>


        <div class="hero-decoration">

            <div class="decoration-circle">

                <span>OUR</span>

                <strong>TEAM</strong>

                <small>PORTFOLIO</small>

            </div>

        </div>

    </section>


    <!-- ABOUT / TEAM SECTION -->
    <section class="team-section" id="about">

        <div class="section-heading">

            <span class="eyebrow">
                THE PEOPLE BEHIND THE WORK
            </span>

            <h2>
                Meet Our <span>Team</span>
            </h2>

            <p>
                Get to know the individuals behind this portfolio.
            </p>

        </div>


        <div class="team-grid">

            <?php foreach ($members as $member): ?>

                <?php
                    $skills = $member->getSkills();

                    if (!is_array($skills)) {
                        $skills = explode(',', $skills);
                    }
                ?>

                <article class="member-card">

                    <div class="card-top">

                        <span class="member-number">
                            TEAM MEMBER
                        </span>

                        <span class="member-dot"></span>

                    </div>


                    <!-- MEMBER INITIALS -->
                    <div class="profile-avatar">
                        <?= esc($member->getInitials()) ?>
                    </div>


                    <!-- MEMBER NAME -->
                    <h3>
                        <?= esc($member->getName()) ?>
                    </h3>


                    <!-- COURSE -->
                    <p class="member-course">
                        <?= esc($member->getCourse()) ?>
                    </p>


                    <!-- ROLE -->
                    <span class="role-badge">
                        <?= esc($member->getRole()) ?>
                    </span>


                    <!-- BIO -->
                    <p class="member-bio">
                        <?= esc($member->getBio()) ?>
                    </p>


                    <!-- SKILLS -->
                    <div class="skills-area">

                        <h4>Skills & Expertise</h4>

                        <div class="skill-list">

                            <?php foreach ($skills as $skill): ?>

                                <?php if (trim($skill) !== ''): ?>

                                    <span>
                                        <?= esc(trim($skill)) ?>
                                    </span>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- CONTACT BANNER -->
    <section class="contact-banner" id="contact">

        <div>

            <span class="eyebrow">
                LET'S CONNECT
            </span>

            <h2>
                Have something to discuss?
            </h2>

            <p>
                We would be happy to hear from you.
            </p>

        </div>


        <a href="<?= base_url('contact') ?>" class="secondary-btn">
            Contact Us →
        </a>

    </section>


    <!-- OUR SCHOOL SECTION -->
    <section class="school-section" id="school">

        <span class="eyebrow">
            OUR INSTITUTION
        </span>

        <h2>
            City College of Calapan
        </h2>

        <p>
            Our academic institution helps us develop the knowledge,
            skills, and values needed to become responsible professionals.
            It provides opportunities for learning, growth, and development.
        </p>

        <a href="https://ccc-dlc.cityofcalapan.gov.ph/"
           target="_blank"
           rel="noopener noreferrer"
           class="text-link">

            Visit Official School Website →

        </a>

    </section>


    <!-- DEVELOPER INFORMATION SECTION -->
    <section class="developer-section" id="developer">

        <span class="eyebrow">
            BEHIND THIS WEBSITE
        </span>

        <h2>
            Developed by Our Team
        </h2>

        <p>
            This portfolio showcases our group, our individual
            capabilities, and our understanding of web development
            and object-oriented programming.
        </p>

        <a href="<?= base_url('developer') ?>" class="text-link">
            Developer Information →
        </a>

    </section>

</main>


<!-- FOOTER -->
<footer>

    <div class="footer-content">

        <a href="<?= base_url('/') ?>" class="logo footer-logo">

            <span class="logo-icon">P</span>

            PortfolioTeam

        </a>


        <p>
            © <?= date('Y') ?> Portfolio Team. All rights reserved.
        </p>


        <span>
            City College of Calapan
        </span>

    </div>

</footer>


</body>
</html>
