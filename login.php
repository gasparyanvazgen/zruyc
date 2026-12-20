<?php
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = findUserByUsername($pdo, $username);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    // Չենք ասում, թե կոնկրետ որն է սխալ՝ օգտանունը, թե գաղտնաբառը։
    $error = 'Սխալ օգտանուն կամ գաղտնաբառ։';
}

$pageTitle = 'Մուտք գործել';
?>
<!DOCTYPE html>
<html lang="hy">

<?php require 'includes/head.php'; ?>

<body>
    <?php require 'includes/nav.php'; ?>

    <main>
        <section class="signup-section">
            <h1>Մուտք գործել</h1>
            <p class="form-text">Մուտք գործեք, որպեսզի կարողանաք ավելացնել նորություններ։</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><p><?= e($error) ?></p></div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="signup-form js-validate" novalidate>
                <div class="form-group">
                    <label for="username">Օգտանուն</label>
                    <input type="text" id="username" name="username" placeholder="vigen_harutyunyan" value="<?= e($username) ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Գաղտնաբառ</label>
                    <input type="password" id="password" name="password" placeholder="********" required>
                </div>

                <input type="submit" class="submit-btn" value="Մուտք գործել">
            </form>

            <p class="form-text">Դեռ գրանցվա՞ծ չեք: <a href="signup.php">Գրանցվել</a></p>
        </section>
    </main>

    <?php require 'includes/footer.php'; ?>

    <script src="scripts/main.js"></script>
</body>
</html>
