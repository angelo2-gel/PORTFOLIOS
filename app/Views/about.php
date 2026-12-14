
<?= $this->include('layouts/header') ?>

<section class="page-banner">
    <span class="eyebrow">WHO WE ARE</span>
    <h1>About Our Team</h1>
    <p>Three students with a shared interest in technology and development.</p>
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
