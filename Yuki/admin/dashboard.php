<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// Get statistics
$db = getDB();

$totalUsers = $db->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
$totalMovies = $db->query("SELECT COUNT(*) as count FROM content WHERE type = 'movie'")->fetch()['count'];
$totalSeries = $db->query("SELECT COUNT(*) as count FROM content WHERE type = 'series'")->fetch()['count'];
$totalViews = $db->query("SELECT SUM(views) as total FROM content")->fetch()['total'] ?? 0;

$recentUsers = getAllUsers(5);
$recentContent = getAllContent(5);

// Handle content deletion
if (isset($_POST['delete_content'])) {
    $contentId = (int)$_POST['content_id'];
    deleteContent($contentId);
    redirect('dashboard.php');
}

// Handle user status change
if (isset($_POST['toggle_user_status'])) {
    $userId = (int)$_POST['user_id'];
    $currentStatus = $db->prepare("SELECT status FROM users WHERE id = ?");
    $currentStatus->execute([$userId]);
    $status = $currentStatus->fetch()['status'];
    $newStatus = $status === 'active' ? 'banned' : 'active';
    updateUserStatus($userId, $newStatus);
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <a href="../index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-play"></i></div>
                <span class="logo-text">Yuki</span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> لوحة التحكم</a>
            <a href="add-movie.php"><i class="fas fa-plus"></i> إضافة محتوى</a>
            <a href="users.php"><i class="fas fa-users"></i> المستخدمين</a>
            <a href="../index.php"><i class="fas fa-home"></i> الموقع</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <h1>لوحة التحكم</h1>
            <div class="admin-user">
                <span><?php echo $_SESSION['username']; ?></span>
                <img src="<?php echo $_SESSION['user_avatar'] ?? '../assets/images/default-avatar.jpg'; ?>" alt="">
            </div>
        </header>

        <div class="admin-content">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #e50914, #ff6b6b);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalUsers; ?></h3>
                        <p>المستخدمين</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #2196F3, #03A9F4);">
                        <i class="fas fa-film"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalMovies; ?></h3>
                        <p>الأفلام</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #9C27B0, #E91E63);">
                        <i class="fas fa-tv"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalSeries; ?></h3>
                        <p>المسلسلات</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #4CAF50, #8BC34A);">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo formatViews($totalViews); ?></h3>
                        <p>المشاهدات</p>
                    </div>
                </div>
            </div>

            <!-- Recent Content -->
            <div class="admin-section">
                <div class="section-header">
                    <h2>آخر المحتوى المضاف</h2>
                    <a href="add-movie.php" class="btn-primary"><i class="fas fa-plus"></i> إضافة جديد</a>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>العنوان</th>
                                <th>النوع</th>
                                <th>التصنيف</th>
                                <th>الجودة</th>
                                <th>المشاهدات</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentContent as $content): ?>
                                <tr>
                                    <td>
                                        <div class="content-title">
                                            <img src="<?php echo $content['poster']; ?>" alt="" width="40">
                                            <span><?php echo $content['title']; ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo $content['type'] === 'movie' ? 'فيلم' : 'مسلسل'; ?></td>
                                    <td><?php echo $content['category_name']; ?></td>
                                    <td><span class="quality-badge"><?php echo $content['quality']; ?></span></td>
                                    <td><?php echo formatViews($content['views']); ?></td>
                                    <td><span class="status-badge <?php echo $content['status']; ?>"><?php echo $content['status'] === 'active' ? 'نشط' : 'غير نشط'; ?></span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit-movie.php?id=<?php echo $content['id']; ?>" class="btn-edit" title="تعديل"><i class="fas fa-edit"></i></a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                                <input type="hidden" name="content_id" value="<?php echo $content['id']; ?>">
                                                <button type="submit" name="delete_content" class="btn-delete" title="حذف"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="admin-section">
                <div class="section-header">
                    <h2>آخر المستخدمين</h2>
                    <a href="users.php" class="btn-secondary">عرض الكل</a>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>المستخدم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الدور</th>
                                <th>الحالة</th>
                                <th>تاريخ التسجيل</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentUsers as $user): ?>
                                <tr>
                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar-small"><?php echo substr($user['username'], 0, 1); ?></div>
                                            <span><?php echo $user['username']; ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><span class="role-badge <?php echo $user['role']; ?>"><?php echo $user['role'] === 'admin' ? 'مدير' : 'عضو'; ?></span></td>
                                    <td><span class="status-badge <?php echo $user['status']; ?>"><?php echo $user['status'] === 'active' ? 'نشط' : 'محظور'; ?></span></td>
                                    <td><?php echo date('Y/m/d', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="toggle_user_status" class="btn-toggle" title="تغيير الحالة">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>
