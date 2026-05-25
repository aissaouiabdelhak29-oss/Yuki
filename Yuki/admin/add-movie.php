<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$categories = getCategories();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'type' => $_POST['type'] ?? 'movie',
            'category_id' => $_POST['category_id'] ?? null,
            'poster' => $_POST['poster'] ?? '',
            'video_url' => $_POST['video_url'] ?? '',
            'trailer_url' => $_POST['trailer_url'] ?? '',
            'quality' => $_POST['quality'] ?? 'HD',
            'rating' => $_POST['rating'] ?? 0,
            'duration' => $_POST['duration'] ?? '',
            'year' => $_POST['year'] ?? date('Y'),
            'featured' => isset($_POST['featured']) ? 1 : 0
        ];

        if (empty($data['title']) || empty($data['poster']) || empty($data['video_url'])) {
            $error = 'العنوان والبوستر ورابط الفيديو مطلوبة';
        } else {
            if (addContent($data)) {
                $success = 'تم إضافة المحتوى بنجاح';
            } else {
                $error = 'حدث خطأ أثناء الإضافة';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة محتوى - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <a href="../index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-play"></i></div>
                <span class="logo-text">Yuki</span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><i class="fas fa-chart-line"></i> لوحة التحكم</a>
            <a href="add-movie.php" class="active"><i class="fas fa-plus"></i> إضافة محتوى</a>
            <a href="users.php"><i class="fas fa-users"></i> المستخدمين</a>
            <a href="../index.php"><i class="fas fa-home"></i> الموقع</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <h1>إضافة محتوى جديد</h1>
            <div class="admin-user">
                <span><?php echo $_SESSION['username']; ?></span>
                <img src="<?php echo $_SESSION['user_avatar'] ?? '../assets/images/default-avatar.jpg'; ?>" alt="">
            </div>
        </header>

        <div class="admin-content">
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>

            <div class="form-container">
                <form method="POST" class="admin-form">
                    <input type="hidden" name="csrf_token" value="<?php echo getCSRFToken(); ?>">

                    <div class="form-row">
                        <div class="form-group">
                            <label>العنوان</label>
                            <input type="text" name="title" required placeholder="عنوان الفيلم أو المسلسل">
                        </div>

                        <div class="form-group">
                            <label>النوع</label>
                            <select name="type" required>
                                <option value="movie">فيلم</option>
                                <option value="series">مسلسل</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>الوصف</label>
                        <textarea name="description" rows="4" placeholder="وصف المحتوى"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>التصنيف</label>
                            <select name="category_id">
                                <option value="">اختر التصنيف</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>الجودة</label>
                            <select name="quality">
                                <option value="HD">HD</option>
                                <option value="FHD">FHD</option>
                                <option value="4K">4K</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>رابط البوستر</label>
                            <input type="url" name="poster" required placeholder="https://example.com/poster.jpg">
                        </div>

                        <div class="form-group">
                            <label>رابط الفيديو</label>
                            <input type="url" name="video_url" required placeholder="https://example.com/video.mp4">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>رابط الإعلان (اختياري)</label>
                            <input type="url" name="trailer_url" placeholder="https://example.com/trailer.mp4">
                        </div>

                        <div class="form-group">
                            <label>التقييم</label>
                            <input type="number" name="rating" min="0" max="10" step="0.1" placeholder="8.5">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>المدة</label>
                            <input type="text" name="duration" placeholder="2:30 أو 10 حلقات">
                        </div>

                        <div class="form-group">
                            <label>سنة الإصدار</label>
                            <input type="number" name="year" value="<?php echo date('Y'); ?>" min="1900" max="2099">
                        </div>
                    </div>

                    <div class="form-group checkbox-group">
                        <label class="checkbox">
                            <input type="checkbox" name="featured">
                            <span>محتوى مميز (يظهر في الصفحة الرئيسية)</span>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-plus"></i> إضافة المحتوى
                        </button>
                        <a href="dashboard.php" class="btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
