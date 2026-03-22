<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5">
    <div class="row mb-5 text-center">
        <h1 class="display-4 fw-bold text-gradient">Contact Us</h1>
        <p class="lead text-white-50">Got questions? We're here to help.</p>
    </div>

    <div class="row g-5 align-items-center">
        <div class="col-md-6">
            <div class="card bg-dark border-secondary p-4 h-100">
                <div class="card-body">
                    <h3 class="text-white fw-bold mb-4">Get In Touch</h3>
                    <div class="d-flex align-items-center mb-4 text-white-50">
                        <i class="fas fa-map-marker-alt text-primary fs-3 me-3"></i>
                        <div>
                            <h5 class="text-white mb-0">Location</h5>
                            <p class="mb-0">Main Campus, State University</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4 text-white-50">
                        <i class="fas fa-phone-alt text-primary fs-3 me-3"></i>
                        <div>
                            <h5 class="text-white mb-0">Phone</h5>
                            <p class="mb-0">+91 98765 43210</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-white-50">
                        <i class="fas fa-envelope text-primary fs-3 me-3"></i>
                        <div>
                            <h5 class="text-white mb-0">Email</h5>
                            <p class="mb-0">info@aavishkar.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-dark border-secondary p-4">
                <div class="card-body">
                    <?php flash('contact_success'); ?>
                    <form action="<?php echo URLROOT; ?>/pages/contact" method="post">
                        <div class="mb-3">
                            <label class="form-label text-white-50">Name</label>
                            <input type="text" name="name" class="form-control bg-transparent text-white border-secondary <?php echo (!empty($data['name_error'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>">
                            <div class="invalid-feedback"><?php echo $data['name_error']; ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white-50">Email</label>
                            <input type="email" name="email" class="form-control bg-transparent text-white border-secondary <?php echo (!empty($data['email_error'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>">
                            <div class="invalid-feedback"><?php echo $data['email_error']; ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white-50">Subject</label>
                            <input type="text" name="subject" class="form-control bg-transparent text-white border-secondary" value="<?php echo $data['subject']; ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-white-50">Message</label>
                            <textarea name="message" class="form-control bg-transparent text-white border-secondary <?php echo (!empty($data['message_error'])) ? 'is-invalid' : ''; ?>" rows="4"><?php echo $data['message']; ?></textarea>
                            <div class="invalid-feedback"><?php echo $data['message_error']; ?></div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill btn-glow">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
