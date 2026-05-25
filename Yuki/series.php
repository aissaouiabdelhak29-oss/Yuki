<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$category = isset($_GET['category']) ? (int)$_GET['category'] : null;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

$series = getSeries($perPage, $offset, $category);
$totalSeries = getContentCount($category);
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المسلسلات - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="page-header">
        <div class="section-container">
            <h1><i class="fas fa-tv"></i> المسلسلات</h1>
            <p>تابع أحدث المسلسلات والحلقات الجديدة</p>
        </div>
    </div>

    <section class="movies-section">
        <div class="section-container">
            <div class="filter-bar">
                <a href="series.php" class="filter-btn <?php echo !$category ? 'active' : ''; ?>">الكل</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="series.php?category=<?php echo $cat['id']; ?>" 
                       class="filter-btn <?php echo $category == $cat['id'] ? 'active' : ''; ?>">
                        <?php echo $cat['name']; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="movies-grid">
                <?php if (empty($series)): ?>
                    <div class="no-results">
                        <i class="fas fa-tv"></i>
                        <p>لا توجد مسلسلات في هذا التصنيف</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($series as $s): ?>
                        <div class="movie-card">
                            <a href="watch.php?id=<?php echo $s['id']; ?>">
                                <div class="movie-poster">
                                    <img src="<?php echo $s['poster']; ?>" alt="<?php echo $s['title']; ?>">
                                    <div class="movie-quality"><?php echo $s['quality']; ?></div>
                                    <div class="movie-rating"><i class="fas fa-star"></i> <?php echo $s['rating']; ?></div>
                                    <div class="movie-overlay">
                                        <div class="play-btn"><i class="fas fa-play"></i></div>
                                    </div>
                                </div>
                                <div class="movie-info">
                                    <h3 class="movie-title"><?php echo $s['title']; ?></h3>
                                    <div class="movie-meta">
                                        <span class="movie-year"><i class="fas fa-calendar"></i> <?php echo $s['year']; ?></span>
                                        <span class="movie-duration"><i class="fas fa-list"></i> <?php echo $s['duration']; ?></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if ($totalSeries > $perPage): ?>
                <div class="pagination-wrapper">
                    <?php echo pagination($totalSeries, $perPage, $page, 'series.php' . ($category ? '?category=' . $category . '&' : '?')); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
