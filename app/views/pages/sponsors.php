<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5">
    <div class="row mb-5 text-center">
        <h1 class="display-4 fw-bold text-gradient">Our Sponsors</h1>
        <p class="lead text-white-50">Empowering innovation at Aavishkar.</p>
    </div>

    <?php 
    $tiers = ['Title', 'Gold', 'Silver', 'Bronze'];
    foreach($tiers as $tier):
        $tierSponsors = array_filter($data['sponsors'], function($s) use ($tier) { return $s->tier == $tier; });
        if(count($tierSponsors) > 0):
    ?>
    <div class="mb-5">
        <h3 class="text-center text-primary text-uppercase letter-spacing-1 fw-bold mb-4"><?php echo $tier; ?> Sponsors</h3>
        <div class="row g-4 justify-content-center">
            <?php foreach($tierSponsors as $sponsor): ?>
            <div class="col-md-3 col-6 text-center">
                <div class="card bg-white h-100 border-0 p-3 hover-glow">
                    <?php if($sponsor->logo_url): ?>
                        <img src="<?php echo URLROOT; ?>/public/img/<?php echo $sponsor->logo_url; ?>" class="img-fluid my-auto mx-auto" style="max-height: 80px;" alt="<?php echo $sponsor->name; ?>">
                    <?php else: ?>
                        <div class="py-4 fw-bold text-dark fs-5 my-auto"><?php echo $sponsor->name; ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php 
        endif;
    endforeach; 
    ?>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
