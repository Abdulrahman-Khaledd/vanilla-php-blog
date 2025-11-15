<?php
require_once 'config/database.php';
$post_id = $_GET['id'] ?? 0;
// Get post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch();
if (!$post) {
    die("Post not found!");
}
// Increase views
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $post['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">My Blog</a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Post -->
                <article>
                    <h1 class="mb-3"><?php echo $post['title']; ?></h1>

                    <div class="text-muted mb-4">
                        Posted on: <?php echo date('F j, Y', strtotime($post['created_at'])); ?> |
                        Views: <?php echo $post['views']; ?>
                    </div>
                    <?php if (!empty($post['image'])): ?>
                        <img src="uploads/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" class="img-fluid mb-4 rounded">
                    <?php endif; ?>
                    <div class="post-content mb-4">
                        <?php echo nl2br($post['content']); ?>
                    </div>
                    <a href="index.php" class="btn btn-primary">Back to Posts</a>
                </article>
            </div>
        </div>
    </div>
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">&copy; <?= date('Y') ?> My Blog</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>