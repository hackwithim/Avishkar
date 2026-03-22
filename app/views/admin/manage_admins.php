<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <!-- Custom Styles for Module Checkboxes -->
        <style>
            .module-toggle-btn {
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.1) !important;
                transition: all 0.3s ease;
            }
            .module-toggle-btn .toggle-indicator {
                opacity: 0.1;
                transform: scale(0.8);
                transition: all 0.3s ease;
            }
            .btn-check:checked + .module-toggle-btn {
                background: rgba(0, 229, 255, 0.1);
                border-color: #00e5ff !important;
                box-shadow: 0 0 20px rgba(0, 229, 255, 0.2), inset 0 0 10px rgba(0, 229, 255, 0.1);
            }
            .btn-check:checked + .module-toggle-btn .toggle-indicator {
                opacity: 1;
                transform: scale(1);
                color: #00e5ff;
            }
            .btn-check:checked + .module-toggle-btn .icon-box {
                background: rgba(0, 229, 255, 0.2) !important;
                color: #00e5ff !important;
                box-shadow: 0 0 10px rgba(0, 229, 255, 0.4);
            }
            .modal-glass {
                background: rgba(15, 23, 42, 0.85) !important; 
                backdrop-filter: blur(24px); 
                border: 1px solid rgba(255,255,255,0.05) !important; 
                border-radius: 1.5rem;
            }
        </style>

        <?php flash('admin_success'); ?>
        <?php flash('admin_error'); ?>

        <?php
        $myTier = $data['current_tier'];
        $tierLabels = [
            2 => 'Event Core Admins (Tier 2)',
            3 => 'Team Leads (Tier 3)',
            4 => 'Department Coordinators (Tier 4)',
            5 => 'Volunteers (Tier 5)',
        ];
        $tierColors = [2=>'#0dcaf0', 3=>'#20c997', 4=>'#fd7e14', 5=>'#adb5bd'];
        $tierIcons  = [2=>'fas fa-star', 3=>'fas fa-sitemap', 4=>'fas fa-university', 5=>'fas fa-hand-holding-heart'];
        ?>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h1 class="fw-bold text-white mb-1">Manage Admins</h1>
                <p class="text-white-50 mb-0">
                    You are <span class="text-warning fw-bold">Tier <?php echo $myTier; ?></span> —
                    you can manage all admins at Tier <?php echo $myTier + 1; ?>&nbsp;and below.
                </p>
            </div>
            <?php if(!empty($data['assignable_roles'])): ?>
            <button class="btn btn-primary rounded-pill px-4 btn-glow" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                <i class="fas fa-user-plus me-2"></i>Add Admin
            </button>
            <?php endif; ?>
        </div>

        <!-- Admins table grouped by tier (implicitly sorted by query) -->
        <?php if(empty($data['admins'])): ?>
        <div class="text-center py-5">
            <i class="fas fa-user-friends display-1 text-secondary mb-3"></i>
            <h4 class="text-white-50">No admins below your authority level yet.</h4>
        </div>
        <?php else: ?>

        <!-- Group by tier -->
        <?php
        $grouped = [];
        foreach($data['admins'] as $a) {
            $t = $a->team_tier ?? 5;
            $grouped[$t][] = $a;
        }
        ksort($grouped);
        ?>

        <?php foreach($grouped as $tier => $admins): ?>
        <div class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="px-3 py-1 rounded-pill small fw-bold text-dark"
                     style="background:<?php echo $tierColors[$tier] ?? '#6c757d'; ?>;">
                    <i class="<?php echo $tierIcons[$tier] ?? 'fas fa-user'; ?> me-1"></i>
                    <?php echo $tierLabels[$tier] ?? 'Tier ' . $tier; ?>
                </div>
                <div class="flex-grow-1 border-top border-secondary"></div>
                <span class="text-white-50 small"><?php echo count($admins); ?> admin(s)</span>
            </div>

            <div class="card bg-dark border-secondary">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle">
                            <thead class="text-uppercase small text-white-50">
                                <tr>
                                    <th class="ps-4">Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Modules</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach($admins as $admin): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-white"><?php echo htmlspecialchars($admin->name); ?></div>
                                </td>
                                <td class="text-white-50 small"><?php echo htmlspecialchars($admin->email); ?></td>
                                <td>
                                    <?php if(!empty($admin->role_name)): ?>
                                    <span class="badge rounded-pill px-2" style="background:<?php echo $admin->color ?? '#6c757d'; ?>22; color:<?php echo $admin->color ?? '#6c757d'; ?>; border:1px solid <?php echo $admin->color ?? '#6c757d'; ?>;">
                                        <?php echo htmlspecialchars($admin->role_name); ?>
                                    </span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">Admin</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $assignedMods = $data['module_model']->getUserModules($admin->id);
                                    foreach($assignedMods as $mod):
                                    ?>
                                    <span class="badge bg-primary rounded-pill me-1 mb-1" style="font-size:.65rem;">
                                        <i class="<?php echo $mod->icon; ?> me-1"></i><?php echo $mod->module_name; ?>
                                    </span>
                                    <?php endforeach; ?>
                                    <?php if(empty($assignedMods)): ?>
                                        <span class="text-white-50 small">None assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <!-- Edit Permissions -->
                                    <button class="btn btn-sm btn-outline-primary rounded-pill me-1"
                                            data-bs-toggle="modal" data-bs-target="#editPermsModal<?php echo $admin->id; ?>">
                                        <i class="fas fa-shield-alt me-1"></i>Perms
                                    </button>
                                    <!-- Delete -->
                                    <a href="<?php echo URLROOT; ?>/admin/delete_admin/<?php echo $admin->id; ?>"
                                       class="btn btn-sm btn-outline-danger rounded-pill"
                                       onclick="return confirm('Remove admin <?php echo htmlspecialchars($admin->name); ?>? This cannot be undone.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Per-admin Permissions Modal -->
        <?php foreach($admins as $admin): ?>
        <div class="modal fade" id="editPermsModal<?php echo $admin->id; ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-glass text-white shadow-lg overflow-hidden position-relative border-0">
              <!-- Decorative Neon Orbs -->
              <div class="position-absolute" style="top: -50px; left: -50px; width: 200px; height: 200px; background: rgba(0, 229, 255, 0.15); filter: blur(50px); border-radius: 50%; pointer-events: none;"></div>
              <div class="position-absolute" style="bottom: -50px; right: -50px; width: 200px; height: 200px; background: rgba(176, 39, 255, 0.15); filter: blur(50px); border-radius: 50%; pointer-events: none;"></div>
              
              <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
                <h5 class="modal-title fw-bold letter-spacing-1"><i class="fas fa-shield-alt me-2 text-info"></i> Access Permissions <span class="text-white-50 fs-6 fw-normal ms-2">— <?php echo htmlspecialchars($admin->name); ?></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <form action="<?php echo URLROOT; ?>/admin/update_admin_modules/<?php echo $admin->id; ?>" method="POST" class="position-relative z-1">
                <div class="modal-body p-4">
                    <?php $assignedIds = $data['module_model']->getUserModuleIds($admin->id); ?>
                    <div class="row g-3">
                    <?php foreach($data['all_modules'] as $mod): ?>
                        <div class="col-md-6">
                            <input class="btn-check" type="checkbox" name="modules[]"
                                   id="mod<?php echo $admin->id; ?>_<?php echo $mod->id; ?>"
                                   value="<?php echo $mod->id; ?>"
                                   <?php echo in_array($mod->id, $assignedIds) ? 'checked' : ''; ?>>
                            <label class="btn w-100 d-flex align-items-center justify-content-between p-3 rounded-4 module-toggle-btn text-start" for="mod<?php echo $admin->id; ?>_<?php echo $mod->id; ?>">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="icon-box rounded-circle d-flex align-items-center justify-content-center text-white text-opacity-75" style="width:42px;height:42px;background:rgba(255,255,255,0.05); transition: all 0.3s ease;">
                                        <i class="<?php echo $mod->icon; ?> fs-5"></i>
                                    </div>
                                    <span class="fs-6 fw-bold text-white"><?php echo $mod->module_name; ?></span>
                                </div>
                                <div class="toggle-indicator">
                                    <i class="fas fa-check-circle fs-4 text-white"></i>
                                </div>
                            </label>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
                    <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn px-4 fw-bold text-dark rounded-pill shadow-sm" style="background: linear-gradient(45deg, #00e5ff, #00b4d8);"><i class="fas fa-save me-2"></i> Save Configuration</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>

        <?php endforeach; // tier group ?>
        <?php endif; // admins list ?>
    </main>
</div>

<!-- Add Admin Modal -->
<?php if(!empty($data['assignable_roles'])): ?>
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content modal-glass text-white shadow-lg overflow-hidden position-relative border-0">
      <!-- Decorative Neon Orbs -->
      <div class="position-absolute" style="top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(176, 39, 255, 0.15); filter: blur(50px); border-radius: 50%; pointer-events: none;"></div>
      
      <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
        <h5 class="modal-title fw-bold letter-spacing-1"><i class="fas fa-user-plus me-2 text-info"></i> Provision New Admin</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo URLROOT; ?>/admin/create_admin" method="POST" class="position-relative z-1">
        <div class="modal-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="form-floating border-secondary">
                        <input type="text" name="name" class="form-control bg-transparent text-white border-secondary" id="adminName" required>
                        <label for="adminName" class="text-white-50">Full Name</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating border-secondary">
                        <input type="email" name="email" class="form-control bg-transparent text-white border-secondary" id="adminEmail" required>
                        <label for="adminEmail" class="text-white-50">Email Address</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating border-secondary">
                        <input type="password" name="password" class="form-control bg-transparent text-white border-secondary" id="adminPass" placeholder="Min 6 characters" required minlength="6">
                        <label for="adminPass" class="text-white-50">Secure Password</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating border-secondary">
                        <select name="team_role_id" class="form-select bg-transparent text-white border-secondary" id="adminRole" required style="background-color: var(--dark-bg) !important;">
                            <option value="">— Select a role —</option>
                            <?php foreach($data['assignable_roles'] as $role): ?>
                                <option value="<?php echo $role->id; ?>">
                                    Tier <?php echo $role->tier; ?> — <?php echo $role->role_name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="adminRole" class="text-white-50">Authority Tier Role</label>
                    </div>
                </div>
                <div class="col-12 mt-3">
                    <div class="form-floating border-secondary">
                        <select name="department_id" class="form-select bg-transparent text-white border-secondary" id="adminDept" style="background-color: var(--dark-bg) !important;">
                            <option value="">— None (Global Access) —</option>
                            <?php foreach($data['departments'] as $d): ?>
                                <option value="<?php echo $d->id; ?>"><?php echo htmlspecialchars($d->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="adminDept" class="text-white-50">Assign Department (optional)</label>
                    </div>
                </div>
            </div>

            <hr class="border-secondary border-opacity-25 my-4">
            <div class="d-flex align-items-center mb-3 gap-2">
                <i class="fas fa-boxes text-info fs-5"></i>
                <h6 class="mb-0 fw-bold">Select Module Access</h6>
                <div class="text-white-50 small ms-2">(Leave blank to auto-assign defaults based on role)</div>
            </div>

            <div class="row g-2">
            <?php foreach($data['all_modules'] as $mod): ?>
                <div class="col-md-6">
                    <input class="btn-check" type="checkbox" name="modules[]" id="nm_<?php echo $mod->id; ?>" value="<?php echo $mod->id; ?>">
                    <label class="btn w-100 d-flex align-items-center justify-content-between p-2 rounded-3 module-toggle-btn text-start" for="nm_<?php echo $mod->id; ?>" style="min-height: 50px;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-box rounded-circle d-flex align-items-center justify-content-center text-white text-opacity-75" style="width:30px;height:30px;background:rgba(255,255,255,0.05); transition: all 0.3s ease;">
                                <i class="<?php echo $mod->icon; ?> small"></i>
                            </div>
                            <span class="small fw-bold text-white"><?php echo $mod->module_name; ?></span>
                        </div>
                        <div class="toggle-indicator">
                            <i class="fas fa-check-circle text-white opacity-50"></i>
                        </div>
                    </label>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
        <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
            <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn px-4 fw-bold text-dark rounded-pill shadow-sm" style="background: linear-gradient(45deg, #00e5ff, #00b4d8);"><i class="fas fa-magic me-2"></i> Provision Admin</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
