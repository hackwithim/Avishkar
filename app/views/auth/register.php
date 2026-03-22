<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5 my-5 position-relative z-1">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card p-4 shadow-lg border-0 hover-card" style="background: var(--card-bg); backdrop-filter: blur(20px); border-radius: 1.5rem; overflow: hidden;">
                <!-- Decorative Elements -->
                <div class="position-absolute" style="top: -30px; left: -30px; width: 120px; height: 120px; background: rgba(0, 229, 255, 0.2); filter: blur(40px); border-radius: 50%;"></div>
                <div class="position-absolute" style="bottom: -30px; right: -30px; width: 120px; height: 120px; background: rgba(176, 39, 255, 0.2); filter: blur(40px); border-radius: 50%;"></div>
                
                <div class="card-body position-relative z-1 px-md-4">
                    <div class="text-center mb-5">
                        <div class="d-inline-flex align-items-center justify-content-center bg-dark rounded-circle mb-3 border border-secondary" style="width: 70px; height: 70px;">
                            <i class="fas fa-user-plus fs-2 text-gradient-2"></i>
                        </div>
                        <h2 class="text-white fw-bold mb-1">Create an Account</h2>
                        <p class="text-gray mb-0">Join Aavishkar and start exploring events.</p>
                    </div>

                    <a href="<?php echo URLROOT; ?>/users/googleLogin" class="btn btn-primary w-100 rounded-pill py-3 fw-bold text-uppercase letter-spacing-1 shadow d-flex align-items-center justify-content-center gap-3 hover-card mb-4" style="background: rgba(255,255,255,0.05); color: #fff; border: 1px solid var(--card-border);">
                        <i class="fab fa-google fs-4" style="color: #EA4335;"></i>
                        Sign up with Google
                    </a>
                    
                    <div class="position-relative text-center mb-4 mt-2">
                        <hr class="border-secondary">
                        <span class="position-absolute px-3 text-gray small bg-black rounded-pill" style="top: -12px; left: 50%; transform: translateX(-50%); border: 1px solid var(--card-border);">Or sign up with email</span>
                    </div>

                    <form action="<?php echo URLROOT; ?>/users/register" method="post">
                        <!-- Name and Phone row -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="name" class="form-control bg-dark text-white <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" id="nameInput" placeholder="John Doe" value="<?php echo $data['name']; ?>" style="border-radius: 1rem;">
                                    <label for="nameInput" class="text-gray"><i class="fas fa-id-card me-2 text-primary"></i>Full Name</label>
                                    <div class="invalid-feedback ps-3"><?php echo $data['name_err']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="phone" class="form-control bg-dark text-white <?php echo (!empty($data['phone_err'])) ? 'is-invalid' : ''; ?>" id="phoneInput" placeholder="9876543210" value="<?php echo $data['phone']; ?>" style="border-radius: 1rem;">
                                    <label for="phoneInput" class="text-gray"><i class="fas fa-phone-alt me-2 text-primary"></i>Phone (Optional)</label>
                                    <div class="invalid-feedback ps-3"><?php echo $data['phone_err']; ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control bg-dark text-white <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" id="emailInput" placeholder="name@example.com" value="<?php echo $data['email']; ?>" style="border-radius: 1rem;">
                            <label for="emailInput" class="text-gray"><i class="fas fa-envelope me-2 text-primary"></i>Email address</label>
                            <div class="invalid-feedback ps-3"><?php echo $data['email_err']; ?></div>
                        </div>
                        
                        <!-- Passwords row -->
                        <div class="row g-3 mb-5">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" name="password" class="form-control bg-dark text-white <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" id="passwordInput" placeholder="Password" value="<?php echo $data['password']; ?>" style="border-radius: 1rem;">
                                    <label for="passwordInput" class="text-gray"><i class="fas fa-lock me-2 text-primary"></i>Password</label>
                                    <div class="invalid-feedback ps-3"><?php echo $data['password_err']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" name="confirm_password" class="form-control bg-dark text-white <?php echo (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>" id="confirmPasswordInput" placeholder="Confirm Password" value="<?php echo $data['confirm_password']; ?>" style="border-radius: 1rem;">
                                    <label for="confirmPasswordInput" class="text-gray"><i class="fas fa-shield-check me-2 text-primary"></i>Confirm Password</label>
                                    <div class="invalid-feedback ps-3"><?php echo $data['confirm_password_err']; ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit -->
                        <button type="submit" class="btn btn-primary w-100 rounded-pill mb-4 btn-glow py-3 fw-bold text-uppercase letter-spacing-1 shadow">
                            <i class="fas fa-rocket me-2"></i>Create Account
                        </button>
                    </form>
                        
                    <p class="text-center text-gray mb-0 mt-4 border-top border-secondary pt-4">Already have an account? 
                        <a href="<?php echo URLROOT; ?>/users/login" class="text-gradient fw-bold ms-1 text-decoration-none hover-white">Log In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
