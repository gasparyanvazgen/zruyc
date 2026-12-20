<?php
require_once 'includes/auth.php';

// Մուտք եղած օգտատերը գրանցման կարիք չունի։
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    // Սերվերային ստուգում (JS-ի ստուգումը կարելի է շրջանցել, սա՝ ոչ)։
    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Օգտանունը պետք է պարունակի միայն լատինատառեր, թվեր և _ նշանը, 3-50 նիշ։';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Գաղտնաբառը պետք է լինի առնվազն 6 նիշ։';
    }
    if ($password !== $passwordConfirm) {
        $errors[] = 'Գաղտնաբառերը չեն համընկնում։';
    }

    if (!$errors) {
        if (existsUserByUsername($pdo, $username)) {
            $errors[] = 'Այս օգտանունն արդեն զբաղված է։';
        }
    }

    if (!$errors) {
        // Գաղտնաբառը հեշավորվում է saveUser()-ի ներսում։
        $userId = saveUser($pdo, $username, $password);

        // Գրանցվելուց հետո միանգամից մուտք ենք գործում։
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;

        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Ստեղծել հաշիվ';
?>
<!DOCTYPE html>
<html lang="hy">

<?php require 'includes/head.php'; ?>

<body>
    <?php require 'includes/nav.php'; ?>

    <main>
        <section class="signup-section">
            <h1>Ստեղծել հաշիվ</h1>
            <p class="form-text">Գրանցվեք, որպեսզի կարողանաք ավելացնել նորություններ։</p>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="signup.php" method="POST" class="signup-form js-validate" novalidate>
                <div class="form-group">
                    <label for="username">Օգտանուն</label>
                    <input type="text" id="username" name="username" placeholder="vigen_harutyunyan" value="<?= e($username) ?>" required>
                    <span class="form-text">Միայն տառեր, թվեր և ընդգծման նշան (_): 3-50 նիշ:</span>
                </div>

                <div class="form-group">
                    <label for="password">Գաղտնաբառ</label>
                    <input type="password" id="password" name="password" placeholder="********" required>
                    <span class="form-text">Առնվազն 6 նիշ:</span>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Կրկնել գաղտնաբառը</label>
                    <input type="password" id="password_confirm" name="password_confirm" placeholder="********" required>
                </div>

                <input type="submit" class="submit-btn" value="Գրանցվել">
            </form>

            <p class="form-text">Արդեն ունե՞ք հաշիվ: <a href="login.php">Մուտք գործել</a></p>
        </section>
    </main>

    <?php require 'includes/footer.php'; ?>

    <script src="scripts/main.js"></script>
</body>
</html>
