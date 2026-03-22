<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('sponsor_success'); ?>
        <?php flash('sponsor_error'); ?>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h1 class="fw-bold text-white mb-1"><i class="fas fa-handshake text-warning me-2"></i> Sponsors Management</h1>
                <p class="text-white-50 mb-0">Record incoming sponsorships, set branding tiers, and monitor overall capital.</p>
            </div>
            <button class="btn btn-warning rounded-pill px-4 btn-glow text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#addSponsorModal">
                <i class="fas fa-plus me-2"></i>Add Sponsor
            </button>
        </div>

        <div class="row mb-5">
            <div class="col-md-4">
                <div class="card bg-dark border-secondary overflow-hidden position-relative" style="border-radius:1rem;">
                    <div class="position-absolute" style="top:-30px;right:-30px;width:100px;height:100px;background:rgba(25, 135, 84, 0.2);filter:blur(30px);border-radius:50%;"></div>
                    <div class="card-body p-4 position-relative z-1 d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-black border border-secondary me-3" style="width:60px;height:60px;">
                            <i class="fas fa-indian-rupee-sign text-success fs-3"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 fw-bold mb-1">Total Contributions</p>
                            <h3 class="text-white fw-bold mb-0">₹<?php echo number_format($data['total_amount'], 2); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-lg mb-5 overflow-hidden" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border-radius: 1.5rem;">
            <div class="card-header bg-transparent border-bottom border-secondary border-opacity-25 p-4">
                <h5 class="mb-0 text-white fw-bold text-uppercase letter-spacing-1 small"><i class="fas fa-list text-primary me-2"></i> Official Sponsor Registry</h5>
            </div>
            
            <?php if(empty($data['sponsors'])): ?>
                <div class="p-5 text-center">
                    <i class="fas fa-handshake-slash display-1 text-secondary opacity-25 mb-3"></i>
                    <h5 class="text-white-50">No sponsors recorded yet.</h5>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle" style="background:transparent;">
                        <thead>
                            <tr>
                                <th class="text-white-50 small text-uppercase letter-spacing-1 border-secondary py-3 px-4">Sponsor Brand / Name</th>
                                <th class="text-white-50 small text-uppercase letter-spacing-1 border-secondary py-3">Tier</th>
                                <th class="text-white-50 small text-uppercase letter-spacing-1 border-secondary py-3">Contribution</th>
                                <th class="text-white-50 small text-uppercase letter-spacing-1 border-secondary py-3">Links & Config</th>
                                <th class="text-white-50 small text-uppercase letter-spacing-1 border-secondary py-3 px-4 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['sponsors'] as $sp): ?>
                                <tr>
                                    <td class="px-4 py-3 border-secondary border-opacity-25">
                                        <div class="d-flex align-items-center gap-3">
                                            <?php if($sp->logo_url): ?>
                                                <img src="<?php echo htmlspecialchars($sp->logo_url); ?>" alt="<?php echo htmlspecialchars($sp->name); ?>" class="rounded-circle bg-white border border-secondary" style="width:40px;height:40px;object-fit:cover;">
                                            <?php else: ?>
                                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center border border-secondary" style="width:40px;height:40px;background:#2d3748;">
                                                    <span class="fw-bold"><?php echo substr($sp->name, 0, 1); ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <h6 class="text-white fw-bold mb-0"><?php echo htmlspecialchars($sp->name); ?></h6>
                                                <small class="text-white-50">Added <?php echo date('M d, Y', strtotime($sp->created_at)); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="border-secondary border-opacity-25">
                                        <?php 
                                            $badgeClass = 'bg-secondary text-white';
                                            if($sp->tier == 'Title')  $badgeClass = 'bg-primary text-white';
                                            if($sp->tier == 'Gold')   $badgeClass = 'bg-warning text-dark';
                                            if($sp->tier == 'Silver') $badgeClass = 'bg-light text-dark';
                                            if($sp->tier == 'Bronze') $badgeClass = 'bg-danger text-white';
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?> rounded-pill px-3 py-2 fw-bold"><i class="fas fa-crown me-1 small"></i> <?php echo $sp->tier; ?></span>
                                    </td>
                                    <td class="border-secondary border-opacity-25 text-success fw-bold ps-4">
                                        ₹<?php echo number_format($sp->amount, 2); ?>
                                    </td>
                                    <td class="border-secondary border-opacity-25">
                                        <?php if($sp->website_url): ?>
                                            <a href="<?php echo htmlspecialchars($sp->website_url); ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                                <i class="fas fa-external-link-alt me-1"></i> Visit URL
                                            </a>
                                        <?php else: ?>
                                            <span class="text-white-50 small fst-italic">No URL Provided</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 border-secondary border-opacity-25 text-end">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <!-- Edit Sponsor logic via Modal -->
                                            <button class="btn btn-sm btn-outline-light rounded-circle" data-bs-toggle="modal" data-bs-target="#editSponsorModal<?php echo $sp->id; ?>" style="width:34px;height:34px;">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <!-- Delete Button -->
                                            <a href="<?php echo URLROOT; ?>/admin/delete_sponsor/<?php echo $sp->id; ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Remove this sponsor permanently? This will affect the sponsorship sum calculation.');" style="width:34px;height:34px;">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Edit Sponsor Modal embedded inside loop -->
                                <div class="modal fade" id="editSponsorModal<?php echo $sp->id; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(24px); border-radius: 1.5rem;">
                                            <div class="position-absolute" style="top: -30px; left: -30px; width: 150px; height: 150px; background: rgba(0, 229, 255, 0.15); filter: blur(40px); border-radius: 50%;"></div>
                                            <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
                                                <h5 class="modal-title fw-bold text-white text-uppercase small letter-spacing-1"><i class="fas fa-pen me-2 text-primary"></i> Edit Sponsor Data</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="<?php echo URLROOT; ?>/admin/edit_sponsor/<?php echo $sp->id; ?>" method="POST" class="position-relative z-1">
                                                <div class="modal-body p-4 row g-3">
                                                    <div class="col-md-12">
                                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Sponsor Brand Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control text-white border-secondary bg-dark" value="<?php echo htmlspecialchars($sp->name); ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Sponsorship Tier</label>
                                                        <select name="tier" class="form-select text-white border-secondary bg-dark">
                                                            <option value="Title"  <?php echo $sp->tier=='Title'?'selected':'';?>>Title Sponsor</option>
                                                            <option value="Gold"   <?php echo $sp->tier=='Gold'?'selected':'';?>>Gold Class</option>
                                                            <option value="Silver" <?php echo $sp->tier=='Silver'?'selected':'';?>>Silver Class</option>
                                                            <option value="Bronze" <?php echo $sp->tier=='Bronze'?'selected':'';?>>Bronze Class</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Pledged Amount (₹) <span class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" name="amount" class="form-control text-success fw-bold border-secondary bg-dark" value="<?php echo htmlspecialchars($sp->amount); ?>" required>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">External Website URL <span class="text-white-50 fw-normal fst-italic text-none text-lowercase">(Optional)</span></label>
                                                        <input type="url" name="website_url" class="form-control text-white border-secondary bg-dark" value="<?php echo htmlspecialchars($sp->website_url ?? ''); ?>">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Brand Logo Image URL <span class="text-white-50 fw-normal fst-italic text-none text-lowercase">(Optional)</span></label>
                                                        <input type="url" name="logo_url" class="form-control text-white border-secondary bg-dark" value="<?php echo htmlspecialchars($sp->logo_url ?? ''); ?>">
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
                                                    <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Discard Changes</button>
                                                    <button type="submit" class="btn btn-primary px-4 fw-bold rounded-pill text-white btn-glow">Save Updates</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Add Sponsor Modal -->
<div class="modal fade" id="addSponsorModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(24px); border-radius: 1.5rem;">
            <div class="position-absolute" style="top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(255, 193, 7, 0.15); filter: blur(40px); border-radius: 50%;"></div>
            <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
                <h5 class="modal-title fw-bold text-warning text-uppercase small letter-spacing-1"><i class="fas fa-handshake-angle me-2"></i> Register New Sponsor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo URLROOT; ?>/admin/add_sponsor" method="POST" class="position-relative z-1">
                <div class="modal-body p-4 row g-3">
                    <div class="col-md-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Sponsor Brand Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control bg-transparent text-white border-secondary p-3" placeholder="e.g. Acme Corp" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Sponsorship Tier</label>
                        <select name="tier" class="form-select bg-dark text-white border-secondary p-3">
                            <option value="Title">Title Sponsor</option>
                            <option value="Gold">Gold Class</option>
                            <option value="Silver" selected>Silver Class</option>
                            <option value="Bronze">Bronze Class</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Contribution Amount (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control bg-transparent text-success fw-bold border-secondary p-3" placeholder="50000" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Official Website URL <span class="text-white-50 fw-normal fst-italic text-none text-lowercase">(Optional)</span></label>
                        <input type="url" name="website_url" class="form-control bg-transparent text-white border-secondary p-3" placeholder="https://www.acme.com">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Brand Logo Image URL <span class="text-white-50 fw-normal fst-italic text-none text-lowercase">(Optional)</span></label>
                        <input type="url" name="logo_url" class="form-control bg-transparent text-white border-secondary p-3" placeholder="https://.../logo.png">
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
                    <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark px-4 fw-bold rounded-pill text-white hover-glow">Commit Registration</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
