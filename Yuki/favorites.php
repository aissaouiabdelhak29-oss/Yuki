<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$userId = $_SESSION['user_id'];
$favorites = getUserFavorites($userId);

// Handle remove from favorites
if (isset($_POST['remove_favorite'])) {
    $contentId = (int)$_POST['content_id'];
    removeFromFavorites($userId, $contentId);
    redirect('favorites.php');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفضلة - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="page-header">
        <div class="section-container">
            <h1><i class="fas fa-heart"></i> قائمة المفضلة</h1>
            <p>الأفلام والمسلسلات التي أضفتها إلى مفضلتك</p>
        </div>
    </div>

    <section class="movies-section">
        <div class="section-container">
            <?php if (empty($favorites)): ?>
                <div class="no-results">
                    <i class="fas fa-heart-broken" style="font-size: 64px; color: var(--primary); margin-bottom: 20px;"></i>
                    <h3>قائمة المفضلة فارغة</h3>
                    <p>ابدأ بإضافة الأفلام والمسلسلات إلى مفضلتك</p>
                    <a href="movies.php" class="btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-film"></i> تصفح الأفلام
                    </a>
                </div>
            <?php else: ?>
                <div class="movies-grid">
                    <?php foreach ($favorites as $item): ?>
                        <div class="movie-card">
                            <a href="watch.php?id=<?php echo $item['id']; ?>">
                                <div class="movie-poster">
                                    <img src="<?php echo $item['poster']; ?>" alt="<?php echo $item['title']; ?>">
                                    <div class="movie-quality"><?php echo $item['quality']; ?></div>
                                    <div class="movie-rating"><i class="fas fa-star"></i> <?php echo $item['rating']; ?></div>
                                    <div class="movie-overlay">
                                        <div class="play-btn"><i class="fas fa-play"></i></div>
                                    </div>
                                </div>
                                <div class="movie-info">
                                    <h3 class="movie-title"><?php echo $item['title']; ?></h3>
                                    <div class="movie-meta">
                                        <span class="movie-year"><i class="fas fa-calendar"></i> <?php echo $item['year']; ?></span>
                                        <span class="movie-duration"><i class="fas fa-clock"></i> <?php echo $item['duration']; ?></span>
                                    </div>
                                </div>
                            </a>
                            <form method="POST" class="remove-favorite-form">
                                <input type="hidden" name="content_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" name="remove_favorite" class="btn-remove" title="إزالة من المفضلة">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
