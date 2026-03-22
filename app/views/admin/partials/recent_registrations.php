<?php
// Partial: recent_registrations.php
$regs = $data['recent_registrations'] ?? [];
?>
<div class="card bg-dark border-secondary h-100">
    <div class="card-header bg-black border-secondary d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 text-white"><i class="fas fa-clock me-2 text-primary"></i>Recent Registrations</h5>
        <a href="<?php echo URLROOT; ?>/admin/registrations" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead class="text-uppercase small text-white-50">
                    <tr><th class="ps-4">User</th><th>Event</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php if(empty($regs)): ?>
                        <tr><td colspan="4" class="text-center text-white-50 py-5">No registrations yet.</td></tr>
                    <?php else: ?>
                    <?php foreach($regs as $reg): ?>
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-white"><?php echo htmlspecialchars($reg->name); ?></span><br>
                            <small class="text-white-50"><?php echo htmlspecialchars($reg->email); ?></small>
                        </td>
                        <td class="text-white small"><?php echo htmlspecialchars($reg->title); ?></td>
                        <td>
                            <?php if($reg->status=='confirmed'): ?>
                                <span class="badge bg-success">Confirmed</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-white-50 small"><?php echo date('d M Y', strtotime($reg->created_at)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
