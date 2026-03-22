<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('admin_success'); ?>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="fw-bold text-white mb-1">Users</h1>
                <p class="text-white-50 mb-0"><?php echo count($data['users']); ?> registered users in the system.</p>
            </div>
        </div>

        <div class="card bg-dark border-secondary">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle text-white">
                        <thead class="text-uppercase small text-white-50" style="background: rgba(255,255,255,0.05);">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Name / Email</th>
                                <th>Phone</th>
                                <th>Provider</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['users'] as $user): ?>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td class="ps-4 text-white-50"><?php echo $user->id; ?></td>
                                <td>
                                    <span class="fw-bold text-white"><?php echo htmlspecialchars($user->name); ?></span><br>
                                    <small class="text-white-50"><?php echo htmlspecialchars($user->email); ?></small>
                                </td>
                                <td class="text-white-50"><?php echo $user->phone ?: '—'; ?></td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $user->auth_provider=='google' ? 'bg-danger' : 'bg-secondary'; ?>" style="border: 1px solid rgba(255,255,255,0.1);">
                                        <i class="fab fa-<?php echo $user->auth_provider=='google' ? 'google' : 'lock'; ?> me-1"></i>
                                        <?php echo ucfirst($user->auth_provider); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">User</span>
                                </td>
                                <td class="text-white-50 small"><?php echo date('d M Y', strtotime($user->created_at)); ?></td>
                                
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-info rounded-circle me-1" data-bs-toggle="modal" data-bs-target="#userProfileModal_<?php echo $user->id; ?>" title="View Profile">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning rounded-circle me-1" data-bs-toggle="modal" data-bs-target="#editUserModal_<?php echo $user->id; ?>" title="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-circle" data-bs-toggle="modal" data-bs-target="#deleteUserModal_<?php echo $user->id; ?>" title="Delete User">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modals placed outside of responsive table context to prevent clipping -->
        <?php foreach($data['users'] as $user): ?>
            <!-- View Profile Modal -->
            <div class="modal fade" id="userProfileModal_<?php echo $user->id; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content overflow-hidden border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(24px); border-radius: 1.5rem;">
                        <!-- Decorative glow -->
                        <div class="position-absolute" style="top: -20px; left: -20px; width: 150px; height: 150px; background: rgba(0, 229, 255, 0.15); filter: blur(40px); border-radius: 50%;"></div>
                        <div class="position-absolute" style="bottom: -20px; right: -20px; width: 150px; height: 150px; background: rgba(176, 39, 255, 0.15); filter: blur(40px); border-radius: 50%;"></div>
                        
                        <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
                            <h5 class="modal-title text-white fw-bold letter-spacing-1 text-uppercase small">
                                <i class="fas fa-id-badge me-2 text-info"></i> Participant Profile
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <div class="modal-body text-center py-5 position-relative z-1">
                            <div class="position-relative d-inline-block mb-4">
                                <!-- Glowing ring behind picture -->
                                <div class="position-absolute w-100 h-100 rounded-circle" style="background: linear-gradient(45deg, #00e5ff, #b027ff); top: 0; left: 0; filter: blur(10px); opacity: 0.6; transform: scale(1.1);"></div>
                                <?php if($user->profile_pic): ?>
                                    <img src="<?php echo htmlspecialchars($user->profile_pic); ?>" alt="Profile" class="rounded-circle position-relative z-1 shadow-lg" style="width: 110px; height: 110px; object-fit: cover; border: 3px solid rgba(255,255,255,0.1);">
                                <?php else: ?>
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle position-relative z-1 shadow-lg text-white fw-bold display-4" style="width: 110px; height: 110px; background: linear-gradient(135deg, #1e293b, #0f172a); border: 3px solid rgba(255,255,255,0.1);">
                                        <?php echo strtoupper(substr($user->name, 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <h3 class="text-white fw-bold mb-1" style="font-family: var(--font-heading);"><?php echo htmlspecialchars($user->name); ?></h3>
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-4">
                                <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-50 px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-check-circle me-1"></i> Verified User</span>
                            </div>
                            <p class="text-white-50 mb-4 px-3 d-flex align-items-center justify-content-center gap-2">
                                <i class="fas fa-envelope text-gray"></i> <?php echo htmlspecialchars($user->email); ?>
                            </p>
                            
                            <!-- Stats Cards -->
                            <div class="row g-3 px-2">
                                <div class="col-6">
                                    <div class="p-3 rounded-4 shadow-sm h-100 hover-card" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                                        <i class="fas fa-phone-alt fs-4 text-gradient mb-2"></i>
                                        <small class="text-white-50 text-uppercase letter-spacing-1 d-block" style="font-size: 0.65rem;">Phone Base</small>
                                        <span class="text-white fw-bold mt-1 d-block fs-5"><?php echo htmlspecialchars($user->phone ?: 'N/A'); ?></span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded-4 shadow-sm h-100 hover-card" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                                        <i class="fas fa-calendar-check fs-4 text-gradient-2 mb-2"></i>
                                        <small class="text-white-50 text-uppercase letter-spacing-1 d-block" style="font-size: 0.65rem;">Origin Date</small>
                                        <span class="text-white fw-bold mt-1 d-block fs-5"><?php echo date('d M, Y', strtotime($user->created_at)); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit User Modal -->
            <div class="modal fade" id="editUserModal_<?php echo $user->id; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content overflow-hidden border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(24px); border-radius: 1.5rem;">
                        <!-- Decorative glow -->
                        <div class="position-absolute" style="top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(255, 193, 7, 0.15); filter: blur(40px); border-radius: 50%;"></div>
                        
                        <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
                            <h5 class="modal-title text-white fw-bold letter-spacing-1 text-uppercase small">
                                <i class="fas fa-user-edit me-2 text-warning"></i> Modify User Data
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="<?php echo URLROOT; ?>/admin/edit_user/<?php echo $user->id; ?>" method="post" class="position-relative z-1">
                            <div class="modal-body py-4 px-4">
                                <div class="mb-4">
                                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-secondary bg-black bg-opacity-25 text-white-50 border-end-0"><i class="fas fa-user"></i></span>
                                        <input type="text" name="name" class="form-control bg-black bg-opacity-10 text-white border-secondary border-start-0 ps-0 focus-glow" id="editName_<?php echo $user->id; ?>" value="<?php echo htmlspecialchars($user->name); ?>" required style="box-shadow: none;">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-secondary bg-black bg-opacity-25 text-white-50 border-end-0"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control bg-black bg-opacity-10 text-white border-secondary border-start-0 ps-0 focus-glow" id="editEmail_<?php echo $user->id; ?>" value="<?php echo htmlspecialchars($user->email); ?>" required style="box-shadow: none;">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-secondary bg-black bg-opacity-25 text-white-50 border-end-0"><i class="fas fa-phone-alt"></i></span>
                                        <input type="text" name="phone" class="form-control bg-black bg-opacity-10 text-white border-secondary border-start-0 ps-0 focus-glow" id="editPhone_<?php echo $user->id; ?>" value="<?php echo htmlspecialchars($user->phone ?: ''); ?>" style="box-shadow: none;">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
                                <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark shadow-sm">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Delete User Modal -->
            <div class="modal fade" id="deleteUserModal_<?php echo $user->id; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content overflow-hidden border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(24px); border-radius: 1.5rem;">
                        <!-- Decorative glow -->
                        <div class="position-absolute" style="top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(220, 53, 69, 0.15); filter: blur(40px); border-radius: 50%;"></div>
                        
                        <div class="modal-header border-bottom border-danger border-opacity-25 pb-3">
                            <h5 class="modal-title text-danger fw-bold letter-spacing-1 text-uppercase small">
                                <i class="fas fa-exclamation-triangle me-2"></i> Confirm Deletion
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body py-4 px-4 position-relative z-1 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 border border-danger border-opacity-50 text-danger" style="width: 80px; height: 80px; background: rgba(220, 53, 69, 0.1);">
                                <i class="fas fa-user-times fs-1"></i>
                            </div>
                            <h4 class="text-white fw-bold mb-3"><?php echo htmlspecialchars($user->name); ?></h4>
                            <p class="text-white-50 mb-4 px-3">Are you absolutely sure you want to permanently erase this user from the system?</p>
                            
                            <div class="p-3 rounded-3" style="background: rgba(220, 53, 69, 0.1); border: 1px solid rgba(220, 53, 69, 0.2);">
                                <p class="text-danger small fw-bold mb-0">
                                    <i class="fas fa-siren-on me-1"></i> This action is irreversible. All linked registrations passes, and payment records will be completely removed.
                                </p>
                            </div>
                        </div>
                        <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
                            <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
                            <form action="<?php echo URLROOT; ?>/admin/delete_user/<?php echo $user->id; ?>" method="post">
                                <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">Permanently Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </main>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
