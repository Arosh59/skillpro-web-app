<?php
/**
 * SkillPro Institute - Footer Include
 * File: includes/footer.php
 * Description: Global page footer with links and scripts.
 *              Included at the bottom of every public-facing page.
 */
?>
</main><!-- /.main-content -->

<!-- ============================================================
     FOOTER
============================================================ -->
<footer class="footer">
    <div class="footer-container">

        <!-- Brand column -->
        <div class="footer-col footer-brand">
            <a href="/skillpro-web-app/index.php" class="footer-logo">
                <i class="fas fa-graduation-cap"></i>
                Skill<strong>Pro</strong>
            </a>
            <p>Empowering learners with industry-relevant skills through expert-led courses. Start your learning journey today.</p>
            <div class="footer-social">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="/skillpro-web-app/index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                <li><a href="/skillpro-web-app/courses.php"><i class="fas fa-chevron-right"></i> Courses</a></li>
                <li><a href="/skillpro-web-app/register.php"><i class="fas fa-chevron-right"></i> Register</a></li>
                <li><a href="/skillpro-web-app/login.php"><i class="fas fa-chevron-right"></i> Login</a></li>
                <li><a href="/skillpro-web-app/contact.php"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
            </ul>
        </div>

        <!-- Courses column -->
        <div class="footer-col">
            <h4>Popular Courses</h4>
            <ul>
                <li><a href="/skillpro-web-app/courses.php"><i class="fas fa-chevron-right"></i> Web Development</a></li>
                <li><a href="/skillpro-web-app/courses.php"><i class="fas fa-chevron-right"></i> Data Science</a></li>
                <li><a href="/skillpro-web-app/courses.php"><i class="fas fa-chevron-right"></i> UI/UX Design</a></li>
                <li><a href="/skillpro-web-app/courses.php"><i class="fas fa-chevron-right"></i> Machine Learning</a></li>
                <li><a href="/skillpro-web-app/courses.php"><i class="fas fa-chevron-right"></i> Digital Marketing</a></li>
            </ul>
        </div>

        <!-- Contact column -->
        <div class="footer-col">
            <h4>Contact Info</h4>
            <ul class="footer-contact">
                <li><i class="fas fa-map-marker-alt"></i> 123 Education Ave, Tech City, TC 10001</li>
                <li><i class="fas fa-phone-alt"></i> +1 (800) 555-SKILL</li>
                <li><i class="fas fa-envelope"></i> info@skillpro.com</li>
                <li><i class="fas fa-clock"></i> Mon–Fri: 9:00 AM – 6:00 PM</li>
            </ul>
        </div>
    </div>

    <!-- Footer bottom bar -->
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> SkillPro Institute. All rights reserved.</p>
        <p>Built with <i class="fas fa-heart" style="color:#e74c3c;"></i> for learners worldwide.</p>
    </div>
</footer>

<!-- Main JS -->
<script src="/skillpro-web-app/assets/js/main.js"></script>
</body>
</html>
