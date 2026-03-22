<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('team_success'); ?>
        <?php flash('team_error'); ?>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h1 class="fw-bold text-white mb-1">Team Management</h1>
                <p class="text-white-50 mb-0">
                    You are <span class="text-warning fw-bold">Tier <?php echo $data['current_tier']; ?></span>
                    &mdash; you can manage Tier <?php echo $data['current_tier'] + 1; ?>&ndash;5.
                </p>
            </div>
            <?php if(!empty($data['roles'])): ?>
            <button class="btn btn-primary rounded-pill px-4 btn-glow" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                <i class="fas fa-user-plus me-2"></i>Add Member
            </button>
            <?php endif; ?>
        </div>

        <!-- Hierarchy tier summary -->
        <?php
        $tierLabels = [
            1 => ['label'=>'Super Admin',           'icon'=>'fas fa-shield-alt',       'color'=>'#ffc107'],
            2 => ['label'=>'Event Core Admins',      'icon'=>'fas fa-star',              'color'=>'#0dcaf0'],
            3 => ['label'=>'Team Leads',             'icon'=>'fas fa-sitemap',           'color'=>'#20c997'],
            4 => ['label'=>'Dept Coordinators',      'icon'=>'fas fa-university',        'color'=>'#fd7e14'],
            5 => ['label'=>'Volunteers',             'icon'=>'fas fa-hand-holding-heart','color'=>'#adb5bd'],
        ];
        ?>
        <div class="row g-3 mb-5">
            <?php foreach($tierLabels as $tier => $info): ?>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card bg-dark border-secondary text-center p-3 hover-card">
                    <i class="<?php echo $info['icon']; ?> fs-3 mb-2" style="color:<?php echo $info['color']; ?>"></i>
                    <h4 class="fw-bold text-white mb-0"><?php echo $data['tier_counts'][$tier] ?? 0; ?></h4>
                    <p class="text-white-50 small mb-0" style="font-size:.75rem;"><?php echo $info['label']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Org Chart — grouped by tier -->
        <?php
        // Group members by tier
        $grouped = [];
        foreach($data['all_members'] as $m) {
            $grouped[$m->tier][] = $m;
        }
        ksort($grouped);
        ?>

        <div class="mb-5">
            <h5 class="text-white fw-bold mb-3"><i class="fas fa-project-diagram me-2 text-primary"></i>Organisation Chart</h5>
            <?php foreach($grouped as $tier => $members): ?>
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="px-3 py-1 rounded-pill small fw-bold text-dark"
                         style="background:<?php echo $tierLabels[$tier]['color'] ?? '#6c757d'; ?>;">
                        <i class="<?php echo $tierLabels[$tier]['icon'] ?? 'fas fa-user'; ?> me-1"></i>
                        Tier <?php echo $tier; ?> — <?php echo $tierLabels[$tier]['label'] ?? ''; ?>
                    </div>
                    <div class="flex-grow-1 border-top border-secondary"></div>
                </div>
                <div class="row g-3 ps-3">
                    <?php foreach($members as $m): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card bg-dark border-secondary hover-card h-100">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:44px;height:44px;background:<?php echo $m->color; ?>22;">
                                        <i class="<?php echo $m->icon; ?>" style="color:<?php echo $m->color; ?>"></i>
                                    </div>
                                    <div class="min-w-0 flex-grow-1">
                                        <p class="fw-bold text-white mb-0 text-truncate"><?php echo htmlspecialchars($m->name); ?></p>
                                        <p class="small mb-1" style="color:<?php echo $m->color; ?>; font-size:.75rem;"><?php echo $m->role_name; ?></p>
                                        <?php if($m->dept_name): ?>
                                            <span class="badge bg-secondary" style="font-size:.65rem;"><?php echo htmlspecialchars($m->dept_name); ?></span>
                                        <?php endif; ?>
                                        <?php if($m->reports_to_name): ?>
                                            <p class="text-white-50 mb-0 mt-1" style="font-size:.7rem;">↑ <?php echo htmlspecialchars($m->reports_to_name); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if($m->email || $m->phone): ?>
                                <div class="mt-2 pt-2 border-top border-secondary d-flex gap-3">
                                    <?php if($m->email): ?>
                                        <a href="mailto:<?php echo $m->email; ?>" class="text-white-50 small" title="<?php echo $m->email; ?>">
                                            <i class="fas fa-envelope me-1"></i>Mail
                                        </a>
                                    <?php endif; ?>
                                    <?php if($m->phone): ?>
                                        <a href="tel:<?php echo $m->phone; ?>" class="text-white-50 small">
                                            <i class="fas fa-phone me-1"></i><?php echo $m->phone; ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                <!-- Action buttons — only shown if current user outranks this member -->
                                <?php if(canManageTier($m->tier)): ?>
                                <div class="mt-2 d-flex gap-2">
                                    <button class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0 small"
                                            data-bs-toggle="modal" data-bs-target="#editMemberModal<?php echo $m->id; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo URLROOT; ?>/admin/delete_team_member/<?php echo $m->id; ?>"
                                       class="btn btn-xs btn-outline-danger rounded-pill px-2 py-0 small"
                                       onclick="return confirm('Remove <?php echo htmlspecialchars($m->name, ENT_QUOTES); ?> from the team?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                                <?php else: ?>
                                <div class="mt-2">
                                    <span class="small text-white-50"><i class="fas fa-lock me-1"></i>Higher authority</span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal per member -->
                    <?php if(canManageTier($m->tier)): ?>
                    <div class="modal fade" id="editMemberModal<?php echo $m->id; ?>" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content overflow-hidden border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(24px); border-radius: 1.5rem;">
                          <!-- Decorative glow -->
                          <div class="position-absolute" style="top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(0, 229, 255, 0.15); filter: blur(40px); border-radius: 50%;"></div>
                          
                          <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
                            <h5 class="modal-title fw-bold letter-spacing-1 text-white text-uppercase small"><i class="fas fa-edit me-2 text-primary"></i> Modify Profile <span class="text-white-50 fs-6 fw-normal ms-2">— <?php echo htmlspecialchars($m->name); ?></span></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                          </div>
                          <form action="<?php echo URLROOT; ?>/admin/edit_team_member/<?php echo $m->id; ?>" method="POST" class="position-relative z-1">
                            <div class="modal-body p-4">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control bg-transparent text-white border-secondary p-3"
                                               value="<?php echo htmlspecialchars($m->name); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Role <span class="text-danger">*</span></label>
                                        <select name="role_id" class="form-select text-white border-secondary p-3" style="background-color: var(--dark-bg) !important;" required>
                                            <!-- Always include their current role even if we can't normally assign it -->
                                            <?php
                                            $canAssignCurrent = false;
                                            foreach($data['roles'] as $role) {
                                                if($role->id == $m->role_id) $canAssignCurrent = true;
                                            }
                                            if(!$canAssignCurrent && isset($data['all_roles'])):
                                                foreach($data['all_roles'] as $ar):
                                                    if($ar->id == $m->role_id):
                                            ?>
                                                <option value="<?php echo $ar->id; ?>" selected>
                                                    Tier <?php echo $ar->tier; ?> — <?php echo $ar->role_name; ?>
                                                </option>
                                            <?php       endif;
                                                endforeach;
                                            endif;
                                            ?>
                                            <?php foreach($data['roles'] as $role): ?>
                                                <option value="<?php echo $role->id; ?>" <?php echo $m->role_id==$role->id ? 'selected' : ''; ?>>
                                                    Tier <?php echo $role->tier; ?> — <?php echo $role->role_name; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Email</label>
                                        <input type="email" name="email" class="form-control bg-transparent text-white border-secondary p-3"
                                               value="<?php echo htmlspecialchars($m->email ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Phone</label>
                                        <input type="text" name="phone" class="form-control bg-transparent text-white border-secondary p-3"
                                               value="<?php echo htmlspecialchars($m->phone ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Department</label>
                                        <select name="department_id" class="form-select text-white border-secondary p-3" style="background-color: var(--dark-bg) !important;">
                                            <option value="">— None —</option>
                                            <?php foreach($data['departments'] as $d): ?>
                                                <option value="<?php echo $d->id; ?>" <?php echo $m->department_id==$d->id ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($d->name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Reports To</label>
                                        <select name="reports_to" class="form-select text-white border-secondary p-3" style="background-color: var(--dark-bg) !important;">
                                            <option value="">— None —</option>
                                            <?php foreach($data['all_members'] as $pm): ?>
                                                <?php if($pm->id == $m->id) continue; ?>
                                                <option value="<?php echo $pm->id; ?>" <?php echo $m->reports_to==$pm->id ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($pm->name); ?> (<?php echo $pm->role_name; ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-4 pt-3 border-top border-secondary border-opacity-25">
                                        <div class="form-check form-switch p-3 border border-secondary border-opacity-25 rounded-3" style="background:rgba(255,255,255,.02);">
                                            <input class="form-check-input ms-0 me-3 mt-1" type="checkbox" role="switch" name="is_active" id="ia<?php echo $m->id; ?>" <?php echo $m->is_active ? 'checked' : ''; ?> style="width: 2.5rem; height: 1.25rem;">
                                            <label class="form-check-label text-white fw-bold d-flex flex-column ms-1" for="ia<?php echo $m->id; ?>">
                                                <span>Active Member Status</span>
                                                <small class="text-white-50 fw-normal">Toggle this to instantly disable or enable the user's dashboard access.</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
                                <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn px-4 fw-bold text-dark rounded-pill shadow-sm" style="background: linear-gradient(45deg, #00e5ff, #00b4d8);"><i class="fas fa-save me-2"></i> Save Changes</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; // $members foreach ?>
                </div>
            </div>
            <?php endforeach; // tier grouped ?>
            <?php if(empty($data['all_members'])): ?>
                <div class="text-center py-5">
                    <i class="fas fa-users-slash display-1 text-secondary mb-3"></i>
                    <h4 class="text-white-50">No team members yet. Add the first one!</h4>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content overflow-hidden border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(24px); border-radius: 1.5rem;">
      <!-- Decorative glow -->
      <div class="position-absolute" style="top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(176, 39, 255, 0.15); filter: blur(40px); border-radius: 50%;"></div>
      
      <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
        <h5 class="modal-title fw-bold letter-spacing-1 text-white text-uppercase small"><i class="fas fa-user-plus me-2 text-primary"></i> Team Onboarding Pipeline</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo URLROOT; ?>/admin/add_team_member" method="POST" class="position-relative z-1">
        <div class="modal-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control bg-transparent text-white border-secondary p-3" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Role Architecture <span class="text-danger">*</span></label>
                    <select name="role_id" class="form-select text-white border-secondary p-3" style="background-color: var(--dark-bg) !important;" required>
                        <option value="">— Target Role —</option>
                        <?php foreach($data['roles'] as $role): ?>
                            <option value="<?php echo $role->id; ?>">
                                Tier <?php echo $role->tier; ?> — <?php echo $role->role_name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Official Email</label>
                    <input type="email" name="email" class="form-control bg-transparent text-white border-secondary p-3">
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Direct Phone</label>
                    <input type="text" name="phone" class="form-control bg-transparent text-white border-secondary p-3">
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Assigned Department</label>
                    <select name="department_id" class="form-select text-white border-secondary p-3" style="background-color: var(--dark-bg) !important;">
                        <option value="">— Floating Agent (None) —</option>
                        <?php foreach($data['departments'] as $d): ?>
                            <option value="<?php echo $d->id; ?>"><?php echo htmlspecialchars($d->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Chain of Command</label>
                    <select name="reports_to" class="form-select text-white border-secondary p-3" style="background-color: var(--dark-bg) !important;">
                        <option value="">— Independent Node (None) —</option>
                        <?php foreach($data['all_members'] as $pm): ?>
                            <option value="<?php echo $pm->id; ?>"><?php echo htmlspecialchars($pm->name); ?> (<?php echo $pm->role_name; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Induction Date</label>
                    <input type="date" name="joined_at" class="form-control bg-transparent text-white border-secondary p-3" value="<?php echo date('Y-m-d'); ?>" style="color-scheme: dark;">
                </div>
            </div>
        </div>
        <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
            <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn px-4 fw-bold text-dark rounded-pill shadow-sm" style="background: linear-gradient(45deg, #00e5ff, #00b4d8);"><i class="fas fa-magic me-2"></i> Instantiate Member</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
.btn-xs { font-size: .7rem; padding: .15rem .4rem; }
</style>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
