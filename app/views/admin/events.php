<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>
    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('event_added'); ?>
        <?php flash('event_deleted'); ?>
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="fw-bold text-white mb-1">Events</h1>
                <p class="text-white-50 mb-0"><?php echo count($data['events']); ?> events in the system.</p>
            </div>
            <?php if(isSuperAdmin()): ?>
            <a href="<?php echo URLROOT; ?>/admin/add_event" class="btn btn-primary rounded-pill px-4 btn-glow">
                <i class="fas fa-plus me-2"></i>Add Event
            </a>
            <?php endif; ?>
        </div>
        <div class="card bg-dark border-secondary">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead class="text-uppercase small text-white-50">
                            <tr>
                                <th class="ps-4">Title</th><th>Category</th><th>Date</th>
                                <th>Fee (₹)</th><th>Seats (Reg/Total)</th>
                                <?php if(isSuperAdmin()): ?><th class="text-end pe-4">Action</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['events'] as $event): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-white"><?php echo htmlspecialchars($event->title); ?></td>
                                <td><span class="badge bg-secondary rounded-pill"><?php echo ucfirst($event->category); ?></span></td>
                                <td class="text-white-50"><?php echo date('d M Y', strtotime($event->event_date)); ?></td>
                                <td class="text-primary fw-bold">₹<?php echo number_format($event->fee, 2); ?></td>
                                <td>
                                    <span class="text-white"><?php echo $event->registered_seats; ?></span>
                                    <span class="text-white-50"> / <?php echo $event->total_seats; ?></span>
                                </td>
                                <?php if(isSuperAdmin()): ?>
                                <td class="text-end pe-4">
                                    <a href="<?php echo URLROOT; ?>/admin/delete_event/<?php echo $event->id; ?>"
                                       class="btn btn-sm btn-outline-danger rounded-pill"
                                       onclick="return confirm('Delete this event?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
