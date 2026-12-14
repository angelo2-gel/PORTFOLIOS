
<?= $this->include('layouts/header') ?>

<section class="page-banner">
    <span class="eyebrow">WHO WE ARE</span>
    <h1>About Our Team</h1>
    <p>Three students with a shared interest in technology and development.</p>

    <p>
            We are a group of Bachelor of Science in Information Systems
            students from City College of Calapan. We share a common
            interest in technology, programming, and web development.
            As students, we continuously explore new ideas and develop
            our skills to better understand the world of information
            technology.
        </p>

        <p>
            This portfolio website was developed to showcase our
            knowledge, skills, and understanding of web development,
            object-oriented programming, and the CodeIgniter 4 framework.
            It also serves as a platform where we can present our
            individual backgrounds, technical abilities, and experiences.
        </p>
</section>

<section class="section">
    <div class="member-grid">
        <?php foreach ($members as $member): ?>
            <article class="profile-card">

                <div class="profile-top">
                    <div class="member-avatar large">
                        <?= esc($member->getInitials()) ?>
                    </div>

                    <span class="profile-number">TEAM MEMBER</span>
                </div>

                <h2><?= esc($member->getName()) ?></h2>

                <p class="member-role">
                    <?= esc($member->getRole()) ?>
                </p>

                <p class="course">
                    <?= esc($member->getCourse()) ?>
                </p>

                <div class="profile-divider"></div>

                <h4>About Me</h4>
                <p><?= esc($member->getBio()) ?></p>

                <h4>Skills and Technologies</h4>

                <div class="skill-list">
                    <?php foreach ($member->getSkills() as $skill): ?>
                        <span><?= esc($skill) ?></span>
                    <?php endforeach; ?>
                </div>

            </article>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->include('layouts/footer') ?>
