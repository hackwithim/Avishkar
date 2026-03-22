<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5 my-5 position-relative z-1">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card p-4 shadow-lg border-0 hover-card" style="background: var(--card-bg); backdrop-filter: blur(20px); border-radius: 1.5rem; overflow: hidden;">
                <!-- Decorative Elements -->
                <div class="position-absolute" style="top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 229, 255, 0.2); filter: blur(30px); border-radius: 50%;"></div>
                <div class="position-absolute" style="bottom: -20px; left: -20px; width: 100px; height: 100px; background: rgba(176, 39, 255, 0.2); filter: blur(30px); border-radius: 50%;"></div>
                
                <div class="card-body position-relative z-1">
                    <?php flash('register_success'); ?>
                    
                    <div class="text-center mb-5">
                        <div class="d-inline-flex align-items-center justify-content-center bg-dark rounded-circle mb-3 border border-secondary" style="width: 70px; height: 70px;">
                            <i class="fas fa-fingerprint fs-2 text-gradient"></i>
                        </div>
                        <h2 class="text-white fw-bold mb-1">Welcome to Avishkar</h2>
                        <p class="text-gray mb-0">Sign in to manage your events and passes.</p>
                    </div>

                    <!-- Recommended User Login (Google) -->
                    <a href="<?php echo URLROOT; ?>/users/googleLogin" class="btn btn-primary w-100 rounded-pill mb-4 py-3 fw-bold text-uppercase letter-spacing-1 shadow d-flex align-items-center justify-content-center gap-2 hover-card" style="background: rgba(255,255,255,0.05); color: #fff; border: 1px solid var(--card-border);">
                        <i class="fab fa-google fs-4" style="color: #EA4335;"></i>
                        Continue with Google
                    </a>
                    <div class="position-relative text-center mb-4">
                        <hr class="border-secondary">
                        <span class="position-absolute px-3 text-gray small bg-black rounded-pill" style="top: -12px; left: 50%; transform: translateX(-50%); border: 1px solid var(--card-border);">Or continue with email</span>
                    </div>

                    <form action="<?php echo URLROOT; ?>/users/login" method="post">
                        <!-- Email Input -->
                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control bg-dark text-white <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" id="emailInput" placeholder="name@example.com" value="<?php echo $data['email']; ?>" style="border-radius: 1rem;">
                            <label for="emailInput" class="text-gray"><i class="fas fa-envelope me-2 text-primary"></i>Email address</label>
                            <div class="invalid-feedback ps-3"><?php echo $data['email_err']; ?></div>
                        </div>
                        
                        <!-- Password Input -->
                        <div class="form-floating mb-4">
                            <input type="password" name="password" class="form-control bg-dark text-white <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" id="passwordInput" placeholder="Password" value="<?php echo $data['password']; ?>" style="border-radius: 1rem;">
                            <label for="passwordInput" class="text-gray"><i class="fas fa-lock me-2 text-primary"></i>Password</label>
                            <div class="invalid-feedback ps-3"><?php echo $data['password_err']; ?></div>
                        </div>

                        <!-- Checkbox and Forgot pass -->
                        <div class="d-flex justify-content-between align-items-center mb-4 text-white-50 small px-2">
                            <div class="form-check">
                                <input class="form-check-input border-secondary" type="checkbox" id="rememberMe" style="background-color: var(--dark-bg);">
                                <label class="form-check-label text-gray" for="rememberMe">Remember me</label>
                            </div>
                            <a href="#" class="text-primary text-decoration-none hover-white fw-bold">Forgot Password?</a>
                        </div>
                        
                        <!-- Submit -->
                        <button type="submit" class="btn btn-primary w-100 rounded-pill mb-4 btn-glow py-3 fw-bold text-uppercase letter-spacing-1 shadow">
                            <i class="fas fa-sign-in-alt me-2"></i>Secure Login
                        </button>
                    </form>
                    
                    <p class="text-center text-gray mb-0 mt-4 border-top border-secondary pt-4">New to Avishkar? 
                        <a href="<?php echo URLROOT; ?>/users/register" class="text-gradient fw-bold ms-1 text-decoration-none hover-white">Create an Account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
