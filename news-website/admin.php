<?php
require_once "db.php";
$newsList = $pdo->query("SELECT * FROM news ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Newsroom Manager | Pulse</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<header class="site-header"><div class="header-inner"><a class="logo" href="index.php"><span> P </span> PULSE<span class="logo-dot">.</span></a><nav><a href="index.php">View website ↗</a></nav></div></header>
<main class="page-content admin-page"><div class="section-heading"><div><p class="eyebrow">CONTROL ROOM</p><h2>News manager<span>.</span></h2></div><a class="primary-button" href="add.php">+ New story</a></div>
<?php if ($newsList): ?>
<div class="admin-list"><div class="admin-list-head"><span>ARTICLE</span><span>CATEGORY</span><span>ACTIONS</span></div>
<?php foreach ($newsList as $news): ?><div class="admin-row"><div><strong><?= htmlspecialchars($news["title"]) ?></strong><small><?= htmlspecialchars($news["created_at"]) ?></small></div><span class="category"><?= htmlspecialchars($news["category"]) ?></span><div class="actions"><a href="article.php?id=<?= (int)$news["id"] ?>">View</a><a href="edit.php?id=<?= (int)$news["id"] ?>">Edit</a><form action="delete.php" method="POST" onsubmit="return confirm('Delete this story?')"><input type="hidden" name="id" value="<?= (int)$news["id"] ?>"><button class="delete-button" type="submit">Delete</button></form></div></div><?php endforeach; ?>
</div><?php else: ?><div class="empty-state"><h3>Your newsroom is empty.</h3><p>Publish a story to see it listed here.</p><a class="primary-button" href="add.php">+ New story</a></div><?php endif; ?></main>
<footer><a class="logo" href="index.php">PULSE<span class="logo-dot">.</span></a><p>Newsroom management</p><span>© <?= date("Y") ?> PULSE</span></footer>
</body></html>
