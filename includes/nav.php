<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav>
    <div class="logo">
        <a href="index.php">
            <i class="fas fa-comments"></i>
            <span>Զրույց</span>
        </a>
    </div>

    <div class="nav-links">
        <ul>
            <li><a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Գլխավոր</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="add-news.php" class="<?= $currentPage === 'add-news.php' ? 'active' : '' ?>">Ավելացնել նորություն</a></li>
                <li><span class="nav-user"><i class="fas fa-user"></i> <?= e($_SESSION['username']) ?></span></li>
                <li><a href="logout.php">Ելք</a></li>
            <?php else: ?>
                <li><a href="login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">Մուտք գործել</a></li>
                <li><a href="signup.php" class="<?= $currentPage === 'signup.php' ? 'active' : '' ?>">Գրանցվել</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
