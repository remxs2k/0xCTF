
<?php
$pageTitle = 'Dashboard';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> | UMFST CTF</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="app-layout">

    <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main-content">

        <header class="topbar">

            <div class="topbar-search">
                <span>⌕</span>
                <input type="search" placeholder="Search challenges, labs, users...">
            </div>

            <div class="topbar-user">

                <div class="small-avatar">A</div>

                <div>
                    <strong>0xAlice</strong>
                    <span>Beginner</span>
                </div>
            </div>

        </header>

        <div class="dashboard-content">

            <section class="page-heading">
                <div>
                    <h1><span style="color: red;">Welcome</span> to UMFST CTF Platform</h1>
                </div>
            </section>

            <section class="stats-grid">

                <article class="stat-card red">
                    <span class="stat-icon">⚑</span>
                    <div>
                        <strong>24</strong>
                        <span>Total Challenges</span>
                    </div>
                </article>

                <article class="stat-card green">
                    <div>
                        <strong>0</strong>
                        <span>Completed</span>
                    </div>
                </article>

                <article class="stat-card blue">
                    <div>
                        <strong>0</strong>
                        <span>Points Earned</span>
                    </div>
                </article>

                <article class="stat-card yellow">
                    <div>
                        <strong>#--</strong>
                        <span>Global Rank</span>
                    </div>
                </article>

            </section>

            <section class="challenges-section">

                <div class="section-heading">
                    <div>
                        <h2>Featured Challenges</h2>
                    </div>

                    <a href="challenges.php" class="view-all">
                        View all →
                    </a>
                </div>

                <div class="challenge-grid">

                    <article class="challenge-card">
                        <div class="challenge-visual crypto">
                            <span>CRYPTO</span>
                            <div class="visual-symbol">🔐</div>
                        </div>

                        <div class="challenge-info">
                            <div class="challenge-meta">
                                <span class="difficulty easy">EASY</span>
                                <span class="points">100 PTS</span>
                            </div>

                            <h3>Encoded Secrets</h3>
                        </div>
                    </article>

                    <article class="challenge-card">
                        <div class="challenge-visual web">
                            <span>WEB</span>
                            <div class="visual-symbol">🌐</div>
                        </div>

                        <div class="challenge-info">
                            <div class="challenge-meta">
                                <span class="difficulty medium">MEDIUM</span>
                                <span class="points">250 PTS</span>
                            </div>

                            <h3>Broken Authentication</h3>
                            <p>Investigate a vulnerable login system.</p>
                        </div>
                    </article>

                    <article class="challenge-card">
                        <div class="challenge-visual reverse">
                            <span>REVERSING</span>
                            <div class="visual-symbol">⌘</div>
                        </div>

                        <div class="challenge-info">
                            <div class="challenge-meta">
                                <span class="difficulty hard">HARD</span>
                                <span class="points">400 PTS</span>
                            </div>

                            <h3>Hidden Instructions</h3>
                            <p>Analyze the binary and uncover its secrets.</p>
                        </div>
                    </article>

                </div>

            </section>

        </div>

    </main>

</div>

</body>
</html>
