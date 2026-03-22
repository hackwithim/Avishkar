<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5">
    <div class="row mb-5 text-center">
        <h1 class="display-4 fw-bold text-gradient">Our Team</h1>
        <p class="lead text-white-50">Meet the creative minds behind Aavishkar.</p>
    </div>

    <div class="row g-4 justify-content-center text-center">
        <?php foreach($data['team'] as $member) : ?>
            <div class="col-md-4 col-sm-6">
                <div class="card border-0 bg-transparent team-card">
                    <div class="mx-auto rounded-circle overflow-hidden mb-3 border border-3 border-primary hover-glow" style="width: 150px; height: 150px;">
                        <?php if($member->image_url): ?>
                            <img src="<?php echo URLROOT; ?>/public/img/<?php echo $member->image_url; ?>" class="w-100 h-100 object-fit-cover" alt="Team Member">
                        <?php else: ?>
                            <div class="bg-secondary w-100 h-100 d-flex align-items-center justify-content-center">
                                <i class="fas fa-user display-3 text-dark"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h5 class="fw-bold text-white mb-1"><?php echo $member->name; ?></h5>
                    <p class="text-primary fw-semibold small mb-2 text-uppercase letter-spacing-1"><?php echo $member->role; ?></p>
                    <?php if($member->linkedin_url): ?>
                        <a href="<?php echo $member->linkedin_url; ?>" target="_blank" class="text-white-50 fs-5 hover-glow"><i class="fab fa-linkedin"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
