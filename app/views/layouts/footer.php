    </div> <!-- Close main content -->
    <?php if (!str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin')): ?>
    <footer class="text-center text-white pt-5 pb-3 mt-5" style="background: rgba(8, 10, 16, 0.8); border-top: 1px solid var(--card-border); backdrop-filter: blur(10px);">
        <div class="container">
            <div class="row text-md-start">
                <div class="col-md-4 mb-4">
                    <h4 class="fw-bold text-gradient mb-3">AVISHKAR '26</h4>
                    <p class="text-white-50 small pe-md-4">The ultimate technical symposium pushing boundaries and bringing ideas to reality. Join us to experience innovation like never before.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold text-white mb-3">Quick Links</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="<?php echo URLROOT; ?>/pages/workshops" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:0.75rem;"></i>Workshops</a></li>
                        <li><a href="<?php echo URLROOT; ?>/pages/competitions" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:0.75rem;"></i>Competitions</a></li>
                        <li><a href="<?php echo URLROOT; ?>/pages/schedule" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:0.75rem;"></i>Schedule</a></li>
                        <li><a href="<?php echo URLROOT; ?>/pages/contact" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:0.75rem;"></i>Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold text-white mb-3">Connect With Us</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-top mt-4 pt-4 text-center" style="border-color: rgba(255,255,255,0.05) !important;">
                <p class="mb-0 text-white-50 small">&copy; <?php echo date('Y'); ?> <span class="text-gradient fw-bold">AVISHKAR</span>. Designed & Developed by Webworks.</p>
            </div>
        </div>
    </footer>
    <?php endif; ?>
    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?php echo URLROOT; ?>/public/js/main.js"></script>
</body>
</html>
