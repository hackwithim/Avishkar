<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('account_success'); ?>
        <?php flash('account_error'); ?>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h1 class="fw-bold text-white mb-1">Accounts</h1>
                <p class="text-white-50 mb-0">Track credits, debits and receipts per department.</p>
            </div>
            <div class="d-flex gap-2">
                <?php if(isSuperAdmin()): ?>
                <a href="<?php echo URLROOT; ?>/admin/account_departments" class="btn btn-outline-light rounded-pill px-3">
                    <i class="fas fa-building me-1"></i> Manage Depts
                </a>
                <?php endif; ?>
                <?php if($data['active_dept_id']): ?>
                <button class="btn btn-primary rounded-pill px-4 btn-glow" data-bs-toggle="modal" data-bs-target="#addEntryModal">
                    <i class="fas fa-plus me-2"></i>Add Entry
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Department tabs -->
        <div class="mb-4 d-flex flex-wrap gap-2">
            <?php foreach($data['departments'] as $dept): ?>
            <a href="<?php echo URLROOT; ?>/admin/accounts?dept=<?php echo $dept->id; ?>"
               class="btn rounded-pill px-4 py-2 <?php echo $data['active_dept_id']==$dept->id ? 'btn-primary btn-glow' : 'btn-outline-secondary'; ?>">
                <?php echo htmlspecialchars($dept->name); ?>
            </a>
            <?php endforeach; ?>
            <?php if(empty($data['departments'])): ?>
                <p class="text-white-50">No departments assigned to you yet.</p>
            <?php endif; ?>
        </div>

        <!-- Sponsors Overview -->
        <?php if(isset($data['sponsors_total']) && $data['sponsors_total'] > 0): ?>
        <div class="row g-4 mb-5">
            <div class="col-md-5 col-lg-4">
                <a href="<?php echo URLROOT; ?>/admin/sponsors" class="text-decoration-none">
                    <div class="card bg-dark border-secondary hover-card overflow-hidden position-relative">
                        <div class="position-absolute" style="top:-20px; right:-20px; width:100px; height:100px; background:rgba(255,193,7,0.15); filter:blur(30px); border-radius:50%;"></div>
                        <div class="card-body d-flex align-items-center gap-4 p-4 z-1">
                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-black border border-warning" style="width:56px;height:56px;">
                                <i class="fas fa-handshake fs-4 text-warning"></i>
                            </div>
                            <div>
                                <p class="text-white-50 small text-uppercase letter-spacing-1 mb-1">Total Pledged Sponsors</p>
                                <h3 class="text-white fw-bold mb-0">₹<?php echo number_format($data['sponsors_total'], 2); ?></h3>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <?php if($data['active_dept']): ?>
        <!-- Summary Cards -->
        <?php 
            $credit  = $data['summary']->total_credit ?? 0;
            $debit   = $data['summary']->total_debit  ?? 0;
            $balance = $credit - $debit;
        ?>
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card bg-dark border-secondary hover-card">
                    <div class="card-body d-flex align-items-center gap-4 p-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:#19875422;">
                            <i class="fas fa-arrow-down fs-4 text-success"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 mb-1">Total Credits</p>
                            <h3 class="text-success fw-bold mb-0">₹<?php echo number_format($credit, 2); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary hover-card">
                    <div class="card-body d-flex align-items-center gap-4 p-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:#dc354522;">
                            <i class="fas fa-arrow-up fs-4 text-danger"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 mb-1">Total Debits</p>
                            <h3 class="text-danger fw-bold mb-0">₹<?php echo number_format($debit, 2); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary hover-card">
                    <div class="card-body d-flex align-items-center gap-4 p-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:#0d6efd22;">
                            <i class="fas fa-wallet fs-4 text-primary"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 mb-1">Net Balance</p>
                            <h3 class="fw-bold mb-0 <?php echo $balance >= 0 ? 'text-success' : 'text-danger'; ?>">
                                ₹<?php echo number_format(abs($balance), 2); ?>
                                <?php echo $balance < 0 ? '(deficit)' : ''; ?>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Entries Table -->
        <div class="card bg-dark border-secondary">
            <div class="card-header bg-black border-secondary py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white">
                    <i class="fas fa-list me-2 text-primary"></i>
                    <?php echo htmlspecialchars($data['active_dept']->name); ?> — Entries
                </h5>
                <a href="<?php echo URLROOT; ?>/admin/accounts?dept=<?php echo $data['active_dept_id']; ?>&export=1"
                   class="btn btn-sm btn-outline-success rounded-pill">
                    <i class="fas fa-file-csv me-1"></i>Export
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead class="text-uppercase small text-white-50">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Added By</th>
                                <th class="text-end pe-4">Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($data['entries'])): ?>
                                <tr><td colspan="6" class="text-center text-white-50 py-5">No entries yet. Click "Add Entry" to begin.</td></tr>
                            <?php else: ?>
                            <?php foreach($data['entries'] as $entry): ?>
                            <tr>
                                <td class="ps-4 text-white-50 small"><?php echo date('d M Y', strtotime($entry->entry_date)); ?></td>
                                <td>
                                    <?php if($entry->type === 'credit'): ?>
                                        <span class="badge bg-success"><i class="fas fa-arrow-down me-1"></i>Credit</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="fas fa-arrow-up me-1"></i>Debit</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-white"><?php echo htmlspecialchars($entry->description); ?></td>
                                <td class="fw-bold <?php echo $entry->type==='credit' ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $entry->type==='credit' ? '+' : '-'; ?>₹<?php echo number_format($entry->amount, 2); ?>
                                </td>
                                <td class="text-white-50 small"><?php echo htmlspecialchars($entry->added_by_name); ?></td>
                                <td class="text-end pe-4">
                                    <?php if($entry->receipt_path): ?>
                                        <a href="<?php echo URLROOT; ?>/public/img/receipts/<?php echo $entry->receipt_path; ?>"
                                           target="_blank" class="btn btn-sm btn-outline-light rounded-pill">
                                            <i class="fas fa-file-alt me-1"></i>View
                                        </a>
                                    <?php else: ?>
                                        <span class="text-white-50 small">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div>

<!-- Add Entry Modal -->
<div class="modal fade" id="addEntryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark border-secondary text-white">
      <div class="modal-header bg-black border-secondary">
        <h5 class="modal-title"><i class="fas fa-plus-circle me-2 text-primary"></i>Add Account Entry</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo URLROOT; ?>/admin/add_account_entry" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="department_id" value="<?php echo $data['active_dept_id']; ?>">
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-white-50">Entry Type</label>
                    <select name="type" class="form-select bg-black text-white border-secondary" required>
                        <option value="credit">💚 Credit (Income)</option>
                        <option value="debit">🔴 Debit (Expense)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">Amount (₹)</label>
                    <input type="number" name="amount" step="0.01" min="0.01"
                           class="form-control bg-black text-white border-secondary" required>
                </div>
                <div class="col-12">
                    <label class="form-label text-white-50">Date</label>
                    <input type="date" name="entry_date" class="form-control bg-black text-white border-secondary"
                           value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label text-white-50">Description</label>
                    <textarea name="description" rows="2"
                              class="form-control bg-black text-white border-secondary"
                              placeholder="e.g. Sponsorship from TechCorp" required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label text-white-50">Receipt / Bill (optional)</label>
                    <input type="file" name="receipt" class="form-control bg-black text-white border-secondary"
                           accept="image/*,.pdf">
                    <small class="text-white-50 d-block mt-1">Accepted: images or PDF.</small>
                </div>
            </div>
        </div>
        <div class="modal-footer border-secondary">
            <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary rounded-pill btn-glow">Save Entry</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
