<?php
require_once 'includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);

$post = findNewsWithAuthorById($pdo, $id);

if (!$post) {
    http_response_code(404);
}

$pageTitle = $post ? $post['title'] : 'Նորությունը չի գտնվել';
?>
<!DOCTYPE html>
<html lang="hy">

<?php require 'includes/head.php'; ?>

<body>
    <?php require 'includes/nav.php'; ?>

    <main>
        <section class="news-section">
            <?php if (!$post): ?>
                <h1>Նորությունը չի գտնվել</h1>
                <p class="form-text"><a href="index.php">Վերադառնալ նորություններին</a></p>
            <?php else: ?>
                <article class="news-single">
                    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Բոլոր նորությունները</a>
                    <h1><?= e($post['title']) ?></h1>
                    <p class="news-meta">
                        <i class="fas fa-user"></i> <?= e($post['username']) ?>
                        -
                        <i class="far fa-clock"></i> <?= formatDate($post['created_at']) ?>
                    </p>
                    <!-- nl2br-ը պահպանում է տողադարձերը -->
                    <div class="news-body"><?= nl2br(e($post['body'])) ?></div>
                </article>
            <?php endif; ?>
        </section>
    </main>

    <?php require 'includes/footer.php'; ?>

    <script src="scripts/main.js"></script>
</body>
</html>
