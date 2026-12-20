<?php
require_once 'includes/auth.php';

// only logged-in users can access this page
requireLogin();

$errors = [];
$title = '';
$body = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');

    if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
        $errors[] = 'Վերնագիրը պետք է լինի 3-150 նիշ։';
    }
    if (mb_strlen($body) < 10) {
        $errors[] = 'Տեքստը պետք է լինի առնվազն 10 նիշ։';
    }

    if (!$errors) {
        saveNews($pdo, (int) $_SESSION['user_id'], $title, $body);

        header('Location: index.php?added=1');
        exit;
    }
}

$pageTitle = 'Ավելացնել նորություն';
?>
<!DOCTYPE html>
<html lang="hy">

<?php require 'includes/head.php'; ?>

<body>
    <?php require 'includes/nav.php'; ?>

    <main>
        <section class="signup-section wide">
            <h1>Ավելացնել նորություն</h1>
            <p class="form-text">Կիսվեք նորությամբ համայնքի հետ։</p>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="add-news.php" method="POST" class="signup-form js-validate" novalidate>
                <div class="form-group">
                    <label for="title">Վերնագիր</label>
                    <input type="text" id="title" name="title" placeholder="Նորության վերնագիրը" value="<?= e($title) ?>" required>
                    <span class="form-text">3-150 նիշ:</span>
                </div>

                <div class="form-group">
                    <label for="body">Տեքստ</label>
                    <textarea id="body" name="body" rows="10" placeholder="Գրեք նորությունը այստեղ..." required><?= e($body) ?></textarea>
                    <span class="form-text"><span id="body-count">0</span> նիշ, առնվազն 10:</span>
                </div>

                <input type="submit" class="submit-btn" value="Հրապարակել">
            </form>
        </section>
    </main>

    <?php require 'includes/footer.php'; ?>

    <script src="scripts/main.js"></script>
</body>
</html>
