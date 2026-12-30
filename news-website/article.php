<?php
require_once "db.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit("Story not found."); }
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$news) { http_response_code(404); exit("Story not found."); }
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?= htmlspecialchars($news["title"]) ?> | Pulse</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<header class="site-header"><div class="header-inner"><a class="logo" href="index.php"><span> P </span> PULSE<span class="logo-dot">.</span></a><nav><a href="index.php">← Back to newsroom</a><a class="admin-link" href="admin.php">Manage news ↗</a></nav></div></header>
<main class="article-layout"><a class="back-link" href="index.php">← ALL STORIES</a><span class="category article-category"><?= htmlspecialchars($news["category"]) ?></span><h1><?= htmlspecialchars($news["title"]) ?></h1><p class="article-date">PUBLISHED · <?= htmlspecialchars($news["created_at"]) ?></p><div class="article-rule"></div><div class="article-body"><?= nl2br(htmlspecialchars($news["content"])) ?></div><a class="back-link bottom-back" href="index.php">← Back to all stories</a></main>
<footer><a class="logo" href="index.php">PULSE<span class="logo-dot">.</span></a><p>Independent thinking. Informed living.</p><span>© <?= date("Y") ?> PULSE NEWSROOM</span></footer>
</body></html>
