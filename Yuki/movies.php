<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$category = isset($_GET['category']) ? (int)$_GET['category'] : null;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

$movies = getMovies($perPage, $offset, $category);
$totalMovies = getContentCount($category);
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأفلام - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="page-header">
        <div class="section-container">
            <h1><i class="fas fa-film"></i> الأفلام</h1>
            <p>استكشف مكتبتنا الضخمة من الأفلام بجودة عالية</p>
        </div>
    </div>

    <section class="movies-section">
        <div class="section-container">
            <!-- Category Filter -->
            <div class="filter-bar">
                <a href="movies.php" class="filter-btn <?php echo !$category ? 'active' : ''; ?>">الكل</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="movies.php?category=<?php echo $cat['id']; ?>" 
                       class="filter-btn <?php echo $category == $cat['id'] ? 'active' : ''; ?>">
                        <?php echo $cat['name']; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="movies-grid">
                <?php if (empty($movies)): ?>
                    <div class="no-results">
                        <i class="fas fa-film"></i>
                        <p>لا توجد أفلام في هذا التصنيف</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($movies as $movie): ?>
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
                <?php endif; ?>
            </div>

            <?php if ($totalMovies > $perPage): ?>
                <div class="pagination-wrapper">
                    <?php echo pagination($totalMovies, $perPage, $page, 'movies.php' . ($category ? '?category=' . $category . '&' : '?')); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
