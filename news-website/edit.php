<?php
require_once "db.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit("Invalid story ID."); }
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$news) { http_response_code(404); exit("Story not found."); }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $content = trim($_POST["content"] ?? "");
    if ($title !== "" && $category !== "" && $content !== "") {
        $update = $pdo->prepare("UPDATE news SET title = ?, category = ?, content = ? WHERE id = ?");
        $update->execute([$title, $category, $content, $id]);
        header("Location: admin.php"); exit;
    } else { $error = "Please complete all fields."; }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Story | Pulse</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="site-header"><div class="header-inner"><a class="logo" href="index.php"><span> P </span> PULSE<span class="logo-dot">.</span></a><nav><a href="admin.php">← News manager</a></nav></div></header>
<main class="form-layout"><p class="eyebrow">CONTROL ROOM / EDIT ARTICLE</p><h1>Refine the <em>story.</em></h1><p class="form-intro">Update the article details below.</p><?php if ($error): ?><p class="error-message"><?= htmlspecialchars($error) ?></p><?php endif; ?><form method="POST" class="news-form"><label for="title">Headline</label><input id="title" name="title" value="<?= htmlspecialchars($news["title"]) ?>" required><label for="category">Category</label><input id="category" name="category" value="<?= htmlspecialchars($news["category"]) ?>" required><label for="content">Story content</label><textarea id="content" name="content" required><?= htmlspecialchars($news["content"]) ?></textarea><div class="form-actions"><button class="primary-button" type="submit">Save changes ↗</button><a class="cancel-link" href="admin.php">Cancel</a></div></form></main>
</body></html>
