<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>
    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <h1 class="fw-bold text-white mb-1">Contact Messages</h1>
        <p class="text-white-50 mb-4"><?php echo count($data['messages']); ?> message(s) received.</p>
        <div class="row g-4">
            <?php if(empty($data['messages'])): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-envelope-open display-1 text-secondary mb-3"></i>
                    <h4 class="text-white-50">No messages found.</h4>
                </div>
            <?php else: ?>
            <?php foreach($data['messages'] as $msg): ?>
            <div class="col-md-6">
                <div class="card bg-dark border-secondary text-white h-100 hover-card">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom border-secondary">
                            <h5 class="fw-bold mb-0 text-primary"><?php echo htmlspecialchars($msg->subject); ?></h5>
                            <span class="small text-white-50 flex-shrink-0 ms-3"><?php echo date('d M Y', strtotime($msg->created_at)); ?></span>
                        </div>
                        <p class="fw-bold mb-0"><?php echo htmlspecialchars($msg->name); ?></p>
                        <a href="mailto:<?php echo $msg->email; ?>" class="small text-white-50 text-decoration-none d-block mb-3"><?php echo $msg->email; ?></a>
                        <p class="mb-0 bg-black p-3 rounded-3 border border-secondary text-white-50 small"><?php echo nl2br(htmlspecialchars($msg->message)); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
