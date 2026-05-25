<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$users = getAllUsers($perPage, $offset);
$totalUsers = getDB()->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];

// Handle user status change
if (isset($_POST['toggle_user_status'])) {
    $userId = (int)$_POST['user_id'];
    $currentStatus = getDB()->prepare("SELECT status FROM users WHERE id = ?");
    $currentStatus->execute([$userId]);
    $status = $currentStatus->fetch()['status'];
    $newStatus = $status === 'active' ? 'banned' : 'active';
    updateUserStatus($userId, $newStatus);
    redirect('users.php');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المستخدمين - Yuki</title>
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
            <a href="add-movie.php"><i class="fas fa-plus"></i> إضافة محتوى</a>
            <a href="users.php" class="active"><i class="fas fa-users"></i> المستخدمين</a>
            <a href="../index.php"><i class="fas fa-home"></i> الموقع</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <h1>إدارة المستخدمين</h1>
            <div class="admin-user">
                <span><?php echo $_SESSION['username']; ?></span>
                <img src="<?php echo $_SESSION['user_avatar'] ?? '../assets/images/default-avatar.jpg'; ?>" alt="">
            </div>
        </header>

        <div class="admin-content">
            <div class="admin-section">
                <div class="section-header">
                    <h2>قائمة المستخدمين</h2>
                    <span class="count-badge"><?php echo $totalUsers; ?> مستخدم</span>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>المستخدم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الدور</th>
                                <th>الحالة</th>
                                <th>تاريخ التسجيل</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $index => $user): ?>
                                <tr>
                                    <td><?php echo $offset + $index + 1; ?></td>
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
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($totalUsers > $perPage): ?>
                    <div class="pagination-wrapper">
                        <?php echo pagination($totalUsers, $perPage, $page, 'users.php?'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
