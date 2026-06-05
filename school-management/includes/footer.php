<?php
$school_email = getSetting('school_email');
$whatsapp_url = whatsappLink(getSetting('school_whatsapp') ?: getSetting('school_phone'), 'Hello I have a question');
?>
    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="text-warning mb-3"><i class="bi bi-mortarboard-fill"></i> <?php echo getSetting('school_name'); ?></h5>
                    <p class="text-light"><?php echo getSetting('school_tagline'); ?></p>
                    <p class="text-light"><i class="bi bi-geo-alt"></i> <?php echo getSetting('school_address'); ?></p>
                    <p class="text-light"><i class="bi bi-telephone"></i> <?php echo getSetting('school_phone'); ?></p>
                    <?php if ($school_email): ?>
                    <p class="text-light"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($school_email); ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-lg-2">
                    <h6 class="text-warning mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="about.php" class="text-light text-decoration-none">About Us</a></li>
                        <li><a href="classes.php" class="text-light text-decoration-none">Classes</a></li>
                        <li><a href="admissions.php" class="text-light text-decoration-none">Admissions</a></li>
                        <li><a href="contact.php" class="text-light text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-warning mb-3">Important Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="notices.php" class="text-light text-decoration-none">Notices</a></li>
                        <li><a href="gallery.php" class="text-light text-decoration-none">Gallery</a></li>
                        <li><a href="teachers.php" class="text-light text-decoration-none">Our Teachers</a></li>
                        <li><a href="admin/login.php" class="text-light text-decoration-none">Admin Login</a></li>
                        <li><a href="teacher/login.php" class="text-light text-decoration-none">Teacher Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-warning mb-3">Connect With Us</h6>
                    <div class="d-flex gap-3 mb-3">
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-youtube"></i></a>
                    </div>
                    <a href="<?php echo htmlspecialchars($whatsapp_url); ?>" 
                       class="btn btn-success btn-sm" target="_blank">
                        <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                    </a>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(getSetting('school_name')); ?>. <?php echo htmlspecialchars(getSetting('footer_text')); ?></p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">Powered by <?php echo htmlspecialchars(SITE_NAME); ?> v<?php echo VERSION; ?></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="<?php echo htmlspecialchars($whatsapp_url); ?>" 
       class="whatsapp-float" target="_blank" title="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
