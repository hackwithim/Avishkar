<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>
    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('account_success'); ?>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="fw-bold text-white mb-1">Manage Departments</h1>
                <p class="text-white-50 mb-0">Create departments and assign coordinator admins.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo URLROOT; ?>/admin/accounts" class="btn btn-outline-light rounded-pill px-3">
                    <i class="fas fa-arrow-left me-1"></i> Back to Accounts
                </a>
                <button class="btn btn-primary rounded-pill px-4 btn-glow" data-bs-toggle="modal" data-bs-target="#addDeptModal">
                    <i class="fas fa-plus me-2"></i>Add Department
                </button>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach($data['departments'] as $dept): ?>
            <?php $assignedIds = $data['account_model']->getAdminDepartmentIds(0); /* placeholder */ ?>
            <div class="col-md-6">
                <div class="card bg-dark border-secondary hover-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="fw-bold text-white mb-1"><?php echo htmlspecialchars($dept->name); ?></h5>
                                <p class="text-white-50 small mb-0"><?php echo htmlspecialchars($dept->description ?? ''); ?></p>
                            </div>
                            <span class="badge bg-primary rounded-pill">Dept #<?php echo $dept->id; ?></span>
                        </div>

                        <!-- Assign admin form -->
                        <form action="<?php echo URLROOT; ?>/admin/assign_dept_admin/<?php echo $dept->id; ?>" method="POST" class="mt-3 pt-3 border-top border-secondary d-flex gap-2">
                            <select name="user_id" class="form-select form-select-sm bg-black text-white border-secondary flex-grow-1">
                                <option value="">— Assign an admin —</option>
                                <?php foreach($data['admins'] as $admin): ?>
                                    <option value="<?php echo $admin->id; ?>"><?php echo htmlspecialchars($admin->name); ?> (<?php echo $admin->email; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="fas fa-user-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<!-- Add Department Modal -->
<div class="modal fade" id="addDeptModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark border-secondary text-white">
      <div class="modal-header bg-black border-secondary">
        <h5 class="modal-title">Add Department</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo URLROOT; ?>/admin/account_departments" method="POST">
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label text-white-50">Department Name</label>
                <input type="text" name="name" class="form-control bg-black text-white border-secondary" required placeholder="e.g. Civil Engineering">
            </div>
            <div class="mb-3">
                <label class="form-label text-white-50">Description (optional)</label>
                <input type="text" name="description" class="form-control bg-black text-white border-secondary" placeholder="Short description">
            </div>
        </div>
        <div class="modal-footer border-secondary">
            <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary rounded-pill btn-glow">Create Department</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
