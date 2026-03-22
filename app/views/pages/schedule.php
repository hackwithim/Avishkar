<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5">
    <div class="row mb-5 text-center">
        <h1 class="display-4 fw-bold text-gradient">Event Schedule</h1>
        <p class="lead text-white-50">Plan your days with our detailed timeline.</p>
    </div>

    <div class="timeline">
        <?php foreach($data['events'] as $event) : ?>
            <div class="card bg-dark border-secondary mb-3 hover-card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center text-md-start mb-3 mb-md-0">
                            <h5 class="text-primary fw-bold mb-0"><?php echo date('h:i A', strtotime($event->event_time)); ?></h5>
                            <span class="text-white-50 small"><?php echo date('d M Y', strtotime($event->event_date)); ?></span>
                        </div>
                        <div class="col-md-8">
                            <h4 class="text-white fw-bold mb-1"><?php echo $event->title; ?> <span class="badge bg-secondary ms-2 rounded-pill"><?php echo ucfirst($event->category); ?></span></h4>
                            <p class="text-white-50 mb-2 small"><i class="fas fa-map-marker-alt me-1 text-primary"></i> <?php echo $event->venue; ?></p>
                            <p class="text-white-50 mb-0"><?php echo substr($event->description, 0, 100); ?>...</p>
                        </div>
                        <div class="col-md-2 text-center text-md-end mt-3 mt-md-0">
                            <a href="<?php echo URLROOT; ?>/dashboard/register/<?php echo $event->id; ?>" class="btn btn-outline-primary rounded-pill btn-glow">Join</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
