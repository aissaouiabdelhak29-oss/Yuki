<?php
// This file should be included at the top of each page after auth.php
$currentUser = getCurrentUser();
$categories = getCategories();
?>
<!-- Header -->
<header class="header" id="header">
    <div class="header-container">
        <a href="index.php" class="logo">
            <div class="logo-icon"><i class="fas fa-play"></i></div>
            <span class="logo-text">Yuki</span>
        </a>

        <ul class="nav-links">
            <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>الرئيسية</a></li>
            <li><a href="movies.php" <?php echo basename($_SERVER['PHP_SELF']) == 'movies.php' ? 'class="active"' : ''; ?>>أفلام</a></li>
            <li><a href="series.php" <?php echo basename($_SERVER['PHP_SELF']) == 'series.php' ? 'class="active"' : ''; ?>>مسلسلات</a></li>
            <li><a href="index.php#trending">الأكثر مشاهدة</a></li>
        </ul>

        <div class="header-actions">
            <div class="search-box">
                <form action="search.php" method="GET">
                    <input type="text" name="q" placeholder="ابحث...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <?php if (isLoggedIn()): ?>
                <div class="user-menu">
                    <a href="profile.php" class="user-avatar">
                        <img src="<?php echo $_SESSION['user_avatar'] ?? 'assets/images/default-avatar.jpg'; ?>" alt="">
                        <span><?php echo $_SESSION['username']; ?></span>
                    </a>
                    <a href="favorites.php" class="btn-icon" title="المفضلة"><i class="fas fa-heart"></i></a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php" class="btn-icon" title="لوحة التحكم"><i class="fas fa-cog"></i></a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn-icon" title="تسجيل الخروج"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn-login">
                    <i class="fas fa-user"></i> تسجيل الدخول
                </a>
            <?php endif; ?>

            <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <ul>
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="movies.php">أفلام</a></li>
        <li><a href="series.php">مسلسلات</a></li>
        <li><a href="favorites.php">المفضلة</a></li>
        <li><a href="profile.php">الملف الشخصي</a></li>
    </ul>
</div>
