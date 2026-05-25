<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$query = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$results = [];

if (!empty($query)) {
    $results = searchContent($query, 20);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتائج البحث - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="page-header">
        <div class="section-container">
            <h1><i class="fas fa-search"></i> البحث</h1>
            <form action="search.php" method="GET" class="search-form-large">
                <input type="text" name="q" value="<?php echo $query; ?>" placeholder="ابحث عن فيلم أو مسلسل..." autofocus>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <section class="movies-section">
        <div class="section-container">
            <?php if (!empty($query)): ?>
                <div class="search-results-header">
                    <p>نتائج البحث عن: <strong>"<?php echo $query; ?>"</strong></p>
                    <span><?php echo count($results); ?> نتيجة</span>
                </div>

                <?php if (empty($results)): ?>
                    <div class="no-results">
                        <i class="fas fa-search" style="font-size: 64px; color: var(--text-muted); margin-bottom: 20px;"></i>
                        <h3>لا توجد نتائج</h3>
                        <p>جرب البحث بكلمات مختلفة</p>
                    </div>
                <?php else: ?>
                    <div class="movies-grid">
                        <?php foreach ($results as $item): ?>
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
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search" style="font-size: 64px; color: var(--text-muted); margin-bottom: 20px;"></i>
                    <h3>ابدأ البحث</h3>
                    <p>اكتب اسم الفيلم أو المسلسل في حقل البحث أعلاه</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
