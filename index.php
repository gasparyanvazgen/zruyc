<?php
require_once 'includes/auth.php';

// Բոլոր նորությունները՝ նորից հին, հեղինակի անունով։
$news = findAllNewsWithAuthorOrderByCreatedAtDesc($pdo);

// Կարճ նախադիտում՝ առաջին 200 նիշը։
function excerpt($text, $length = 200)
{
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '…';
}

$pageTitle = 'Նորություններ';
?>
<!DOCTYPE html>
<html lang="hy">

<?php require 'includes/head.php'; ?>

<body>
    <?php require 'includes/nav.php'; ?>

    <main>
        <section class="news-section">
            <div class="news-header">
                <h1>Նորություններ</h1>
                <?php if (isLoggedIn()): ?>
                    <a href="add-news.php" class="btn"><i class="fas fa-plus"></i> Ավելացնել</a>
                <?php endif; ?>
            </div>

            <?php if (isset($_GET['added'])): ?>
                <div class="alert alert-success"><p>Նորությունը հաջողությամբ ավելացվեց։</p></div>
            <?php endif; ?>

            <?php if (!$news): ?>
                <p class="form-text">Դեռ նորություններ չկան։
                    <?php if (isLoggedIn()): ?>
                        <a href="add-news.php">Ավելացրեք առաջինը։</a>
                    <?php else: ?>
                        <a href="login.php">Մուտք գործեք</a>, որպեսզի ավելացնեք առաջինը։
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <?php foreach ($news as $item): ?>
                <article class="news-card">
                    <h2><a href="post.php?id=<?= $item['id'] ?>"><?= e($item['title']) ?></a></h2>
                    <p class="news-meta">
                        <i class="fas fa-user"></i> <?= e($item['username']) ?>
                        -
                        <i class="far fa-clock"></i> <?= formatDate($item['created_at']) ?>
                    </p>
                    <p><?= e(excerpt($item['body'])) ?></p>
                    <a href="post.php?id=<?= $item['id'] ?>" class="read-more">Կարդալ ամբողջը <i class="fas fa-arrow-right"></i></a>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <?php require 'includes/footer.php'; ?>

    <script src="scripts/main.js"></script>
</body>
</html>
