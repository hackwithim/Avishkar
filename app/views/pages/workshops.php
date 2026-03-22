<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5">
    <div class="row mb-5 text-center">
        <h1 class="display-4 fw-bold text-gradient">Workshops</h1>
        <p class="lead text-white-50">Learn from the experts. Build your skills with hands-on sessions.</p>
    </div>

    <div class="row g-4">
        <?php foreach($data['events'] as $event) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="card bg-dark border-secondary h-100 hover-card">
                    <?php if($event->image_url): ?>
                        <img src="<?php echo URLROOT; ?>/public/img/<?php echo $event->image_url; ?>" class="card-img-top" alt="Workshop Image">
                    <?php else: ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-laptop-code display-1 text-dark"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h4 class="card-title fw-bold text-white"><?php echo $event->title; ?></h4>
                        <div class="d-flex justify-content-between mb-3 text-white-50 small">
                            <span><i class="far fa-calendar-alt me-1 text-primary"></i> <?php echo date('d M Y', strtotime($event->event_date)); ?></span>
                            <span><i class="far fa-clock me-1 text-primary"></i> <?php echo date('h:i A', strtotime($event->event_time)); ?></span>
                        </div>
                        <p class="card-text text-white-50"><?php echo substr($event->description, 0, 100); ?>...</p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span class="fs-5 fw-bold text-gradient">₹<?php echo $event->fee; ?></span>
                            <a href="<?php echo URLROOT; ?>/dashboard/register/<?php echo $event->id; ?>" class="btn btn-primary rounded-pill px-4 btn-glow">Register Now</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
