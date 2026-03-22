<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>
    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <h1 class="fw-bold text-white mb-1">Payments</h1>
        <p class="text-white-50 mb-4"><?php echo count($data['payments']); ?> payment records.</p>
        <div class="card bg-dark border-secondary">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead class="text-uppercase small text-white-50">
                            <tr>
                                <th class="ps-4">#</th><th>User</th><th>Amount</th>
                                <th>Transaction ID</th><th>Gateway</th><th>Status</th><th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['payments'] as $pay): ?>
                            <tr>
                                <td class="ps-4 text-white-50"><?php echo $pay->id; ?></td>
                                <td>
                                    <span class="fw-bold text-white"><?php echo htmlspecialchars($pay->name ?? '—'); ?></span><br>
                                    <small class="text-white-50"><?php echo htmlspecialchars($pay->email ?? ''); ?></small>
                                </td>
                                <td class="text-primary fw-bold">₹<?php echo number_format($pay->amount, 2); ?></td>
                                <td><span class="small font-monospace text-secondary bg-black px-2 py-1 rounded"><?php echo $pay->transaction_id; ?></span></td>
                                <td class="text-white-50"><?php echo $pay->gateway; ?></td>
                                <td>
                                    <?php if($pay->status=='success'): ?>
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Success</span>
                                    <?php elseif($pay->status=='failed'): ?>
                                        <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Failed</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-white-50 small"><?php echo date('d M Y', strtotime($pay->created_at)); ?></td>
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
