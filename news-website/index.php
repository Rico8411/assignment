<?php
require_once "db.php";

$stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
$newsList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulse | Newsroom</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="logo" href="index.php"><span> P </span> PULSE<span class="logo-dot">.</span></a>
        <nav><a href="index.php">Home</a><a href="#latest">Latest stories</a><a class="admin-link" href="admin.php">Manage news ↗</a></nav>
    </div>
</header>
<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">INDEPENDENT NEWS · UPDATED DAILY</p>
        <h1>Stories that<br><em>move</em> the world.</h1>
        <p class="hero-description">A clearer view of the events, ideas and people shaping our world.</p>
        <a class="primary-button" href="#latest">Explore the latest <span>↓</span></a>
    </div>
    <div class="hero-mark">P<span>.</span></div>
    <div class="hero-bottom"><span>NEWS / CULTURE / TECHNOLOGY</span><span>STAY CURIOUS.</span></div>
</section>
<main id="latest" class="page-content">
    <div class="section-heading"><div><p class="eyebrow">THE NEWSROOM</p><h2>Latest stories<span>.</span></h2></div><span class="story-count"><?= count($newsList) ?> STORIES</span></div>
    <?php if (count($newsList) > 0): ?>
    <div class="news-grid">
        <?php foreach ($newsList as $index => $news): ?>
        <article class="news-card">
            <div class="card-top"><span class="category"><?= htmlspecialchars($news["category"]) ?></span><span class="story-number">0<?= $index + 1 ?></span></div>
            <h3><?= htmlspecialchars($news["title"]) ?></h3>
            <p class="excerpt"><?= htmlspecialchars(mb_strimwidth($news["content"], 0, 145, "...", "UTF-8")) ?></p>
            <div class="card-footer"><span><?= htmlspecialchars($news["created_at"]) ?></span><a href="article.php?id=<?= (int)$news["id"] ?>">Read story <b>↗</b></a></div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div class="empty-state"><span>01</span><h3>No stories yet.</h3><p>The newsroom is quiet. Add the first article from the management panel.</p><a class="primary-button" href="add.php">Create first story ↗</a></div>
    <?php endif; ?>
</main>
<footer><a class="logo" href="index.php">PULSE<span class="logo-dot">.</span></a><p>Independent thinking. Informed living.</p><span>© <?= date("Y") ?> PULSE NEWSROOM</span></footer>
</body>
</html>
<!-- created by ali mokhtari 40218841054092-->