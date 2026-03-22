<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card bg-dark border-secondary p-4 shadow-lg rounded-4">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-shield-alt display-1 text-primary mb-3"></i>
                        <h2 class="text-white fw-bold">Secure Payment</h2>
                        <p class="text-white-50">Complete your registration for <strong class="text-white"><?php echo $data['event']->title; ?></strong></p>
                    </div>

                    <div class="bg-black p-3 rounded-3 mb-4 text-start border border-secondary">
                        <h5 class="text-white-50 border-bottom border-secondary pb-2 mb-3">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white">Event Name</span>
                            <span class="text-white fw-bold"><?php echo $data['event']->title; ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white">Category</span>
                            <span class="text-white fw-bold"><?php echo ucfirst($data['event']->category); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom border-secondary pb-3">
                            <span class="text-white">Date & Time</span>
                            <span class="text-white fw-bold"><?php echo date('d M Y', strtotime($data['event']->event_date)); ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-white fs-5 fw-bold">Total Amount</span>
                            <span class="text-primary fs-4 fw-bold">₹<?php echo $data['event']->fee; ?></span>
                        </div>
                    </div>

                    <form action="<?php echo URLROOT; ?>/dashboard/register/<?php echo $data['event']->id; ?>" method="post">
                        <!-- Simulated Payment Gateway buttons -->
                        <?php if($data['event']->fee > 0): ?>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold fs-5 btn-glow mb-3"><i class="fas fa-credit-card me-2"></i> Pay ₹<?php echo $data['event']->fee; ?> Now</button>
                            <p class="text-white-50 small"><i class="fas fa-lock me-1"></i> Secured by Mock Razorpay/Stripe Integration.</p>
                        <?php else: ?>
                            <button type="submit" class="btn btn-success w-100 rounded-pill py-3 fw-bold fs-5 btn-glow mb-3"><i class="fas fa-check me-2"></i> Register for Free</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
