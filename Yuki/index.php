<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$currentUser = getCurrentUser();
$categories = getCategories();
$featured = getFeatured(3);
$trending = getTrending(5);
$latestMovies = getMovies(8);
$latestSeries = getSeries(4);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuki - شاهد أفلامك ومسلسلاتك المفضلة</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="header-container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-play"></i></div>
                <span class="logo-text">Yuki</span>
            </a>

            <ul class="nav-links">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="movies.php">أفلام</a></li>
                <li><a href="series.php">مسلسلات</a></li>
                <li><a href="index.php#trending">الأكثر مشاهدة</a></li>
            </ul>

            <div class="header-actions">
                <div class="search-box">
                    <form action="search.php" method="GET">
                        <input type="text" name="q" placeholder="ابحث عن فيلم أو مسلسل...">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>

                <?php if (isLoggedIn()): ?>
                    <div class="user-menu">
                        <a href="profile.php" class="user-avatar">
                            <img src="<?php echo $_SESSION['user_avatar'] ?? 'assets/images/default-avatar.jpg'; ?>" alt="<?php echo $_SESSION['username']; ?>">
                            <span><?php echo $_SESSION['username']; ?></span>
                        </a>
                        <a href="favorites.php" class="btn-icon"><i class="fas fa-heart"></i></a>
                        <?php if (isAdmin()): ?>
                            <a href="admin/dashboard.php" class="btn-icon"><i class="fas fa-cog"></i></a>
                        <?php endif; ?>
                        <a href="logout.php" class="btn-icon"><i class="fas fa-sign-out-alt"></i></a>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-content">
            <?php if (!empty($featured)): ?>
                <?php $heroItem = $featured[0]; ?>
                <div class="hero-badge">
                    <i class="fas fa-fire"></i>
                    الأكثر مشاهدة هذا الأسبوع
                </div>
                <h1 class="hero-title">
                    <?php echo $heroItem['title']; ?>
                </h1>
                <p class="hero-desc">
                    <?php echo substr($heroItem['description'], 0, 150) . '...'; ?>
                </p>
                <div class="hero-buttons">
                    <a href="watch.php?id=<?php echo $heroItem['id']; ?>" class="btn-primary">
                        <i class="fas fa-play"></i> شاهد الآن
                    </a>
                    <a href="watch.php?id=<?php echo $heroItem['id']; ?>" class="btn-secondary">
                        <i class="fas fa-info-circle"></i> المزيد من التفاصيل
                    </a>
                </div>
            <?php else: ?>
                <h1 class="hero-title">
                    عالم من <span>الترفيه</span><br>بين يديك
                </h1>
                <p class="hero-desc">
                    شاهد آلاف الأفلام والمسلسلات بجودة عالية الدقة. استمتع بتجربة مشاهدة فريدة مع Yuki.
                </p>
                <div class="hero-buttons">
                    <a href="movies.php" class="btn-primary">
                        <i class="fas fa-play"></i> ابدأ المشاهدة
                    </a>
                </div>
            <?php endif; ?>

            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">+<?php echo getContentCount(); ?>K</div>
                    <div class="stat-label">فيلم ومسلسل</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4K</div>
                    <div class="stat-label">جودة Ultra HD</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">+1M</div>
                    <div class="stat-label">مستخدم نشط</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">تصفح حسب التصنيف</h2>
                <a href="movies.php" class="view-all">عرض الكل <i class="fas fa-arrow-left"></i></a>
            </div>
            <div class="categories-grid">
                <?php foreach ($categories as $cat): ?>
                    <a href="movies.php?category=<?php echo $cat['id']; ?>" class="category-card">
                        <div class="category-icon"><i class="fas <?php echo $cat['icon']; ?>"></i></div>
                        <div class="category-name"><?php echo $cat['name']; ?></div>
                        <div class="category-count">+<?php echo getContentCount($cat['id']); ?> عنوان</div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Latest Movies -->
    <section class="movies-section" id="movies">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">أحدث الأفلام</h2>
                <a href="movies.php" class="view-all">عرض الكل <i class="fas fa-arrow-left"></i></a>
            </div>
            <div class="movies-grid">
                <?php foreach ($latestMovies as $movie): ?>
                    <div class="movie-card">
                        <a href="watch.php?id=<?php echo $movie['id']; ?>">
                            <div class="movie-poster">
                                <img src="<?php echo $movie['poster']; ?>" alt="<?php echo $movie['title']; ?>">
                                <div class="movie-quality"><?php echo $movie['quality']; ?></div>
                                <div class="movie-rating"><i class="fas fa-star"></i> <?php echo $movie['rating']; ?></div>
                                <div class="movie-overlay">
                                    <div class="play-btn"><i class="fas fa-play"></i></div>
                                </div>
                            </div>
                            <div class="movie-info">
                                <h3 class="movie-title"><?php echo $movie['title']; ?></h3>
                                <div class="movie-meta">
                                    <span class="movie-year"><i class="fas fa-calendar"></i> <?php echo $movie['year']; ?></span>
                                    <span class="movie-duration"><i class="fas fa-clock"></i> <?php echo $movie['duration']; ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Section -->
    <section class="featured">
        <div class="section-container">
            <div class="featured-grid">
                <div class="featured-content">
                    <h2>لماذا <span style="color: var(--primary);">Yuki</span>؟</h2>
                    <p>نقدم لك تجربة مشاهدة فريدة من نوعها مع مكتبة ضخمة من الأفلام والمسلسلات بجودة عالية الدقة.</p>
                    <ul class="featured-list">
                        <li><i class="fas fa-check-circle"></i> جودة 4K Ultra HD مع دعم HDR</li>
                        <li><i class="fas fa-check-circle"></i> مكتبة ضخمة تضم آلاف العناوين</li>
                        <li><i class="fas fa-check-circle"></i> تحديث يومي بأحدث الإصدارات</li>
                        <li><i class="fas fa-check-circle"></i> دعم جميع الأجهزة والشاشات</li>
                        <li><i class="fas fa-check-circle"></i> ترجمة احترافية بلغات متعددة</li>
                    </ul>
                    <a href="movies.php" class="btn-primary">
                        <i class="fas fa-rocket"></i> اكتشف المزيد
                    </a>
                </div>
                <div class="featured-image">
                    <img src="https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?w=600&h=400&fit=crop" alt="Featured">
                    <div class="floating-card floating-card-1">
                        <div class="card-icon"><i class="fas fa-bolt"></i></div>
                        <h4>سرعة فائقة</h4>
                        <p>تحميل فوري بدون تقطيع</p>
                    </div>
                    <div class="floating-card floating-card-2">
                        <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
                        <h4>محتوى آمن</h4>
                        <p>بدون فيروسات أو إعلانات</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trending Section -->
    <section class="trending" id="trending">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">الأكثر مشاهدة</h2>
                <a href="movies.php" class="view-all">عرض الكل <i class="fas fa-arrow-left"></i></a>
            </div>
            <div class="trending-scroll">
                <?php foreach ($trending as $index => $item): ?>
                    <div class="trending-item">
                        <div class="trending-card">
                            <a href="watch.php?id=<?php echo $item['id']; ?>">
                                <div class="movie-poster" style="position: relative;">
                                    <img src="<?php echo $item['poster']; ?>" alt="<?php echo $item['title']; ?>">
                                    <div class="trending-rank"><?php echo $index + 1; ?></div>
                                    <div class="movie-quality"><?php echo $item['quality']; ?></div>
                                    <div class="movie-overlay">
                                        <div class="play-btn"><i class="fas fa-play"></i></div>
                                    </div>
                                </div>
                                <div class="movie-info">
                                    <h3 class="movie-title"><?php echo $item['title']; ?></h3>
                                    <div class="movie-meta">
                                        <span class="movie-year"><i class="fas fa-calendar"></i> <?php echo $item['year']; ?></span>
                                        <span style="color: #ffd700;"><i class="fas fa-star"></i> <?php echo $item['rating']; ?></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Series Section -->
    <section class="movies-section" id="series">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">أحدث المسلسلات</h2>
                <a href="series.php" class="view-all">عرض الكل <i class="fas fa-arrow-left"></i></a>
            </div>
            <div class="movies-grid">
                <?php foreach ($latestSeries as $series): ?>
                    <div class="movie-card">
                        <a href="watch.php?id=<?php echo $series['id']; ?>">
                            <div class="movie-poster">
                                <img src="<?php echo $series['poster']; ?>" alt="<?php echo $series['title']; ?>">
                                <div class="movie-quality"><?php echo $series['quality']; ?></div>
                                <div class="movie-rating"><i class="fas fa-star"></i> <?php echo $series['rating']; ?></div>
                                <div class="movie-overlay">
                                    <div class="play-btn"><i class="fas fa-play"></i></div>
                                </div>
                            </div>
                            <div class="movie-info">
                                <h3 class="movie-title"><?php echo $series['title']; ?></h3>
                                <div class="movie-meta">
                                    <span class="movie-year"><i class="fas fa-calendar"></i> <?php echo $series['year']; ?></span>
                                    <span class="movie-duration"><i class="fas fa-list"></i> <?php echo $series['duration']; ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="section-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="index.php" class="logo">
                        <div class="logo-icon"><i class="fas fa-play"></i></div>
                        <span class="logo-text">Yuki</span>
                    </a>
                    <p>منصتك المفضلة لمشاهدة الأفلام والمسلسلات بجودة عالية. نقدم لك تجربة فريدة مع مكتبة ضخمة من المحتوى الممتع.</p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/share/14dXFFBeYYp/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/Yuki____999"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/kyou__999?igsh=bHllanpzYzVoaTlk"><i class="fab fa-instagram"></i></a>
                        <a href="https://t.me/213557740724"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="index.php"><i class="fas fa-chevron-left"></i> الرئيسية</a></li>
                        <li><a href="movies.php"><i class="fas fa-chevron-left"></i> الأفلام</a></li>
                        <li><a href="series.php"><i class="fas fa-chevron-left"></i> المسلسلات</a></li>
                        <li><a href="favorites.php"><i class="fas fa-chevron-left"></i> المفضلة</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h3>التصنيفات</h3>
                    <ul>
                        <?php foreach (array_slice($categories, 0, 4) as $cat): ?>
                            <li><a href="movies.php?category=<?php echo $cat['id']; ?>"><i class="fas fa-chevron-left"></i> <?php echo $cat['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="footer-links">
                    <h3>المساعدة</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> تواصل معنا</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> الأسئلة الشائعة</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> سياسة الخصوصية</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> شروط الاستخدام</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2026 Yuki. جميع الحقوق محفوظة.</p>
                <div class="footer-bottom-links">
                    <a href="#">سياسة الخصوصية</a>
                    <a href="#">شروط الاستخدام</a>
                    <a href="#">DMCA</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
