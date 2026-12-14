<?= view('includes/head') ?>

<section class="page-banner">
    <span class="eyebrow">BEHIND THE WEBSITE</span>
    <h1>Developer Information</h1>
    <p>Meet the team responsible for designing and developing this portfolio.</p>
</section>

<section class="section">
    <div class="developer-intro">
        <span class="eyebrow">OUR GROUP</span>
        <h2>Group Portfolio Development Team</h2>

        <p>
            We are a group of Bachelor of Science in Information Systems students from City College of Calapan. This website was developed to showcase our knowledge, skills, and understanding of web development, object-oriented programming, and the CodeIgniter 4 framework. Through this project, we aim to demonstrate how we apply the concepts and techniques we have learned in our academic journey to create a functional, organized, and user-friendly website.

            As a team, we worked together in planning, designing, and developing this portfolio while sharing our ideas, knowledge, and individual contributions. This project also allowed us to improve our problem-solving, communication, teamwork, and programming skills. It gave us an opportunity to gain practical experience in building web applications and understanding how different components work together in a development environment.
        </p>
    </div>

    <div class="developer-grid">
        <?php foreach ($members as $member): ?>
            <article class="developer-card">
                <div class="member-avatar">
                    <?= esc($member->getInitials()) ?>
                </div>

                <h3><?= esc($member->getName()) ?></h3>

                <p><?= esc($member->getRole()) ?></p>

                <span class="developer-tag">BS Information Systems</span>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="technology-section">
    <span class="eyebrow">OUR TECHNOLOGY STACK</span>
    <h2>Tools and Technologies</h2>

    <div class="technology-grid">
        <div class="technology-card">
            <strong>PHP</strong>
            <span>Backend Development</span>
        </div>

        <div class="technology-card">
            <strong>CodeIgniter 4</strong>
            <span>PHP Framework</span>
        </div>

        <div class="technology-card">
            <strong>HTML5</strong>
            <span>Website Structure</span>
        </div>

        <div class="technology-card">
            <strong>CSS3</strong>
            <span>Website Design</span>
        </div>

        <div class="technology-card">
            <strong>JavaScript</strong>
            <span>Website Interaction</span>
        </div>

        <div class="technology-card">
            <strong>GitHub</strong>
            <span>Version Control</span>
        </div>
    </div>
</section>

<section class="cta-section">
    <h2>Learning Through Collaboration</h2>
    <p>Designed and developed by our team as part of our academic activity.</p>
</section>

<?= view('includes/foot') ?>