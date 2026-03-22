<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('admin_success'); ?>
        <?php flash('admin_error'); ?>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h1 class="fw-bold text-white mb-1"><i class="fas fa-ticket-alt text-primary me-2"></i> Registration Hub</h1>
                <p class="text-white-50 mb-0">Monitor ticket sales, filter candidates, and manage check-ins globally.</p>
            </div>
            <a href="<?php echo URLROOT; ?>/admin/export_registrations?event_id=<?php echo $data['event_filter']; ?>&status=<?php echo $data['status_filter']; ?>&search=<?php echo urlencode($data['search']); ?>"
               class="btn btn-primary rounded-pill px-4 fw-bold btn-glow text-white shadow-sm">
                <i class="fas fa-file-csv me-2"></i>Export CSV Sheet
            </a>
        </div>

        <!-- Global Analytics Dashboard -->
        <?php $s = $data['stats']; ?>
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card border-0 shadow-lg overflow-hidden position-relative h-100" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border-radius: 1.2rem;">
                    <div class="position-absolute" style="top:-20px; right:-20px; width:80px; height:80px; background:rgba(13, 110, 253, 0.2); filter:blur(20px); border-radius:50%;"></div>
                    <div class="card-body p-4 d-flex align-items-center z-1">
                        <div class="rounded-circle bg-black border border-primary d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                            <i class="fas fa-users text-primary fs-4"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 fw-bold mb-1">Total Reg.</p>
                            <h3 class="text-white fw-bold mb-0"><?php echo number_format($s['total']); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-lg overflow-hidden position-relative h-100" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border-radius: 1.2rem;">
                    <div class="position-absolute" style="top:-20px; right:-20px; width:80px; height:80px; background:rgba(25, 135, 84, 0.2); filter:blur(20px); border-radius:50%;"></div>
                    <div class="card-body p-4 d-flex align-items-center z-1">
                        <div class="rounded-circle bg-black border border-success d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                            <i class="fas fa-check-double text-success fs-4"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 fw-bold mb-1">Confirmed</p>
                            <h3 class="text-white fw-bold mb-0"><?php echo number_format($s['confirmed']); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-lg overflow-hidden position-relative h-100" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border-radius: 1.2rem;">
                    <div class="position-absolute" style="top:-20px; right:-20px; width:80px; height:80px; background:rgba(220, 53, 69, 0.2); filter:blur(20px); border-radius:50%;"></div>
                    <div class="card-body p-4 d-flex align-items-center z-1">
                        <div class="rounded-circle bg-black border border-danger d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                            <i class="fas fa-ban text-danger fs-4"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 fw-bold mb-1">Cancelled</p>
                            <h3 class="text-white fw-bold mb-0"><?php echo number_format($s['cancelled']); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-lg overflow-hidden position-relative h-100" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border-radius: 1.2rem;">
                    <div class="position-absolute" style="top:-20px; right:-20px; width:80px; height:80px; background:rgba(255, 193, 7, 0.2); filter:blur(20px); border-radius:50%;"></div>
                    <div class="card-body p-4 d-flex align-items-center z-1">
                        <div class="rounded-circle bg-black border border-warning d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                            <i class="fas fa-coins text-warning fs-4"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 fw-bold mb-1">Ticket Revenue</p>
                            <h3 class="text-white fw-bold mb-0">₹<?php echo number_format($s['revenue'], 2); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Array -->
        <div class="card border-0 shadow-lg mb-4" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border-radius: 1.2rem;">
            <form method="GET" action="<?php echo URLROOT; ?>/admin/registrations" class="card-body p-4 row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label text-white-50 small text-uppercase fw-bold letter-spacing-1">Target Event Program</label>
                    <select name="event_id" class="form-select bg-dark text-white border-secondary">
                        <option value="0">All Global Events</option>
                        <?php foreach($data['events'] as $ev): ?>
                            <option value="<?php echo $ev->id; ?>" <?php echo $data['event_filter']==$ev->id ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ev->title); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-white-50 small text-uppercase fw-bold letter-spacing-1">Registration State</label>
                    <select name="status" class="form-select bg-dark text-white border-secondary">
                        <option value="">Any Status</option>
                        <option value="confirmed" <?php echo $data['status_filter']=='confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="pending"   <?php echo $data['status_filter']=='pending'   ? 'selected' : ''; ?>>Pending</option>
                        <option value="cancelled" <?php echo $data['status_filter']=='cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-white-50 small text-uppercase fw-bold letter-spacing-1">Deep Search</label>
                    <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Scan by Name, Email, or Program..." value="<?php echo htmlspecialchars($data['search']); ?>">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-bold text-white rounded-pill flex-grow-1 shadow-sm"><i class="fas fa-filter me-2"></i>Filter</button>
                    <a href="<?php echo URLROOT; ?>/admin/registrations" class="btn btn-outline-light rounded-pill"><i class="fas fa-undo-alt"></i></a>
                </div>
            </form>
        </div>

        <p class="text-white-50 small fw-bold text-uppercase letter-spacing-1 mb-3"><i class="fas fa-stream me-2"></i> Found <span class="text-primary"><?php echo count($data['registrations']); ?></span> matching profiles</p>

        <!-- Registrations Master Table -->
        <div class="card border-0 shadow-lg overflow-hidden" style="background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(12px); border-radius: 1.5rem;">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle border-0" style="background: transparent;">
                    <thead class="bg-black bg-opacity-50 text-uppercase small letter-spacing-1 text-white-50">
                        <tr>
                            <th class="ps-4 py-4 border-0">Data ID</th>
                            <th class="border-0">Student Profile</th>
                            <th class="border-0">Program Registered</th>
                            <th class="border-0">Billing Ref</th>
                            <th class="border-0">Current State</th>
                            <th class="border-0">Date Secured</th>
                            <th class="text-end pe-4 border-0">Terminal Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($data['registrations'])): ?>
                            <tr><td colspan="7" class="text-center text-white-50 py-5"><i class="fas fa-box-open fs-1 text-secondary opacity-50 mb-3 d-block"></i> No registrations found. Try adjusting active filters.</td></tr>
                        <?php else: ?>
                        <?php foreach($data['registrations'] as $reg): ?>
                        <tr class="border-bottom border-secondary border-opacity-10">
                            <td class="ps-4 text-white-50">#<?php echo $reg->id; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-black border border-secondary text-white fw-bold flex-shrink-0" style="width:40px;height:40px;">
                                        <?php echo substr($reg->name, 0, 1); ?>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-white d-block mb-0"><?php echo htmlspecialchars($reg->name); ?></span>
                                        <span class="text-white-50 small"><?php echo htmlspecialchars($reg->email); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-white fw-bold"><?php echo htmlspecialchars($reg->title); ?></div>
                                <span class="badge bg-secondary rounded-pill opacity-75 small"><i class="fas fa-shapes me-1"></i><?php echo ucfirst($reg->category); ?></span>
                            </td>
                            <td>
                                <?php if($reg->payment_id): ?>
                                    <div class="text-info fw-bold small"><i class="fas fa-receipt me-1"></i><?php echo $reg->payment_id; ?></div>
                                <?php else: ?>
                                    <span class="badge bg-black border border-secondary text-white-50">Free Tier</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($reg->status=='confirmed'): ?>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-3 py-2 rounded-pill fw-bold"><i class="fas fa-check-circle me-1"></i> Confirmed</span>
                                <?php elseif($reg->status=='cancelled'): ?>
                                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 px-3 py-2 rounded-pill fw-bold"><i class="fas fa-times-circle me-1"></i> Cancelled</span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-50 px-3 py-2 rounded-pill fw-bold"><i class="fas fa-clock me-1"></i> Pending</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-white-50 small"><?php echo date('M d, Y', strtotime($reg->created_at)); ?></td>
                            <td class="text-end pe-4 d-flex justify-content-end gap-2">
                                <a href="<?php echo URLROOT; ?>/admin/generate_pass/<?php echo $reg->id; ?>" class="btn btn-sm btn-outline-info rounded-circle" title="View Digital Pass" style="width:34px; height:34px; display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-id-card"></i>
                                </a>
                                
                                <button class="btn btn-sm btn-outline-light rounded-circle" data-bs-toggle="modal" data-bs-target="#editStatusModal<?php echo $reg->id; ?>" title="Change Status" style="width:34px; height:34px; display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>

                                <?php if(isSuperAdmin() || $data['user_tier'] <= 2): ?>
                                    <a href="<?php echo URLROOT; ?>/admin/delete_registration_action/<?php echo $reg->id; ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('WARNING: Permanently purge this registration ticket from the database? This is irreversible.');" title="Purge Ticket" style="width:34px; height:34px; display:flex; align-items:center; justify-content:center;">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Edit Status Modal -->
                        <div class="modal fade" id="editStatusModal<?php echo $reg->id; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                <div class="modal-content border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(24px); border-radius: 1.5rem;">
                                    <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
                                        <h6 class="modal-title fw-bold text-white text-uppercase small letter-spacing-1">Mutate Status — #<?php echo $reg->id; ?></h6>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="<?php echo URLROOT; ?>/admin/update_registration_status" method="POST" class="p-3">
                                        <input type="hidden" name="registration_id" value="<?php echo $reg->id; ?>">
                                        <label class="text-white-50 small mb-2 d-block">Select New State</label>
                                        <select class="form-select bg-dark text-white border-secondary mb-3" name="status">
                                            <option value="pending"   <?php echo $reg->status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $reg->status == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="cancelled" <?php echo $reg->status == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill shadow-sm">Overide Status</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
