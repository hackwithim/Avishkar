<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'] ?? 'events';
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <div class="d-flex align-items-center mb-4">
            <a href="<?php echo URLROOT; ?>/admin/events" class="btn btn-outline-secondary rounded-circle me-3" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="fw-bold text-white mb-0">Add New Event</h1>
        </div>
        
        <div class="card border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(24px); border-radius: 1.5rem; max-width: 900px;">
            <div class="card-body p-4 p-lg-5">
                <form action="<?php echo URLROOT; ?>/admin/add_event" method="post">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Event Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control bg-transparent text-white border-secondary p-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select text-white border-secondary p-3 cursor-pointer" style="background-color: var(--dark-bg);" required>
                                <option value="workshop" class="text-white bg-dark border-0 p-2">Workshop</option>
                                <option value="competition" class="text-white bg-dark border-0 p-2">Competition</option>
                                <option value="other" class="text-white bg-dark border-0 p-2">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Fee (INR) <span class="text-danger">*</span></label>
                            <input type="number" name="fee" class="form-control bg-transparent text-white border-secondary p-3" value="0.00" required>
                        </div>
                        
                        <hr class="border-secondary border-opacity-25 my-4">

                        <div class="col-md-4">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Date <span class="text-danger">*</span></label>
                            <input type="date" name="event_date" class="form-control bg-transparent text-white border-secondary p-3" style="color-scheme: dark;" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Time <span class="text-danger">*</span></label>
                            <input type="time" name="event_time" class="form-control bg-transparent text-white border-secondary p-3" style="color-scheme: dark;" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Total Seats <span class="text-danger">*</span></label>
                            <input type="number" name="total_seats" class="form-control bg-transparent text-white border-secondary p-3" placeholder="e.g. 150" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Venue <span class="text-danger">*</span></label>
                            <input type="text" name="venue" class="form-control bg-transparent text-white border-secondary p-3" placeholder="e.g. Main Auditorium" required>
                        </div>

                        <hr class="border-secondary border-opacity-25 my-4">

                        <div class="col-md-12">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Image Name <span class="fw-normal text-white-50 text-lowercase">(stored in public/img/events)</span></label>
                            <input type="text" name="image_url" class="form-control bg-transparent text-white border-secondary p-3" placeholder="thumbnail.jpg">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control bg-transparent text-white border-secondary p-3" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-5">
                        <a href="<?php echo URLROOT; ?>/admin/events" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold text-white-50 me-3">Cancel</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm" style="background: linear-gradient(45deg, #00e5ff, #00b4d8); border:none;"><i class="fas fa-plus me-2"></i> Publish Event</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
