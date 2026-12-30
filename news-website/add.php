<?php
require_once "db.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $content = trim($_POST["content"] ?? "");
    if ($title !== "" && $category !== "" && $content !== "") {
        $stmt = $pdo->prepare("INSERT INTO news (title, category, content) VALUES (?, ?, ?)");
        $stmt->execute([$title, $category, $content]);
        header("Location: admin.php"); exit;
    } else { $error = "Please complete all fields."; }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>New Story | Pulse</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="site-header"><div class="header-inner"><a class="logo" href="index.php"><span> P </span> PULSE<span class="logo-dot">.</span></a><nav><a href="admin.php">← News manager</a></nav></div></header>
<main class="form-layout"><p class="eyebrow">CONTROL ROOM / NEW ARTICLE</p><h1>Publish a <em>story.</em></h1><p class="form-intro">Add a new article to the Pulse newsroom.</p><?php if ($error): ?><p class="error-message"><?= htmlspecialchars($error) ?></p><?php endif; ?><form method="POST" class="news-form"><label for="title">Headline</label><input id="title" name="title" placeholder="Enter the article headline" required><label for="category">Category</label><input id="category" name="category" placeholder="Technology, Business, Culture..." required><label for="content">Story content</label><textarea id="content" name="content" placeholder="Write your story here..." required></textarea><div class="form-actions"><button class="primary-button" type="submit">Publish story ↗</button><a class="cancel-link" href="admin.php">Cancel</a></div></form></main>
</body></html>
