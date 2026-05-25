<?php
// This file should be included at the bottom of each page
?>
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
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-telegram"></i></a>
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
