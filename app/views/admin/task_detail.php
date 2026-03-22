<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('task_success'); ?>
        <?php $task = $data['task']; ?>

        <!-- Back -->
        <a href="<?php echo URLROOT; ?>/admin/tasks" class="btn btn-sm btn-outline-secondary rounded-pill mb-4">
            <i class="fas fa-arrow-left me-1"></i>Back to Tasks
        </a>

        <?php
        $priorityColors = ['urgent'=>'#dc3545','high'=>'#fd7e14','medium'=>'#ffc107','low'=>'#198754'];
        $statusBadges   = [
            'pending'     => ['warning',  'text-dark',  'clock'],
            'in_progress' => ['primary',  'text-white', 'spinner fa-spin'],
            'completed'   => ['success',  'text-white', 'check-circle'],
            'cancelled'   => ['danger',   'text-white', 'times-circle'],
        ];
        $sb = $statusBadges[$task->status] ?? ['secondary','text-white','circle'];
        $overdue = ($task->due_date && $task->status !== 'completed' && $task->status !== 'cancelled' && strtotime($task->due_date) < time());
        ?>

        <div class="row g-4">
            <!-- Task Detail Card -->
            <div class="col-lg-5">
                <div class="card bg-dark border-secondary h-100">
                    <!-- Coloured top bar by priority -->
                    <div style="height:4px; background:<?php echo $priorityColors[$task->priority] ?? '#6c757d'; ?>; border-radius:0.5rem 0.5rem 0 0;"></div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-<?php echo $sb[0]; ?> <?php echo $sb[1]; ?> rounded-pill px-3 py-2">
                                <i class="fas fa-<?php echo $sb[2]; ?> me-1"></i><?php echo ucwords(str_replace('_',' ',$task->status)); ?>
                            </span>
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background:<?php echo $priorityColors[$task->priority] ?? '#6c757d'; ?>22; color:<?php echo $priorityColors[$task->priority] ?? '#6c757d'; ?>; border:1px solid <?php echo $priorityColors[$task->priority] ?? '#6c757d'; ?>;">
                                <?php echo ucfirst($task->priority); ?> Priority
                            </span>
                        </div>

                        <h2 class="fw-bold text-white mb-3"><?php echo htmlspecialchars($task->title); ?></h2>

                        <?php if($task->description): ?>
                            <p class="text-white-50 mb-4"><?php echo nl2br(htmlspecialchars($task->description)); ?></p>
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-6">
                                <p class="text-white-50 small text-uppercase mb-1">Assigned To</p>
                                <p class="text-white fw-bold mb-0"><?php echo htmlspecialchars($task->assignee_name); ?></p>
                                <small style="color:<?php echo $task->color; ?>"><?php echo $task->role_name; ?></small>
                            </div>
                            <div class="col-6">
                                <p class="text-white-50 small text-uppercase mb-1">Assigned By</p>
                                <p class="text-white fw-bold mb-0"><?php echo htmlspecialchars($task->assigned_by_name); ?></p>
                            </div>
                            <div class="col-6">
                                <p class="text-white-50 small text-uppercase mb-1">Due Date</p>
                                <p class="fw-bold mb-0 <?php echo $overdue ? 'text-danger' : 'text-white'; ?>">
                                    <?php echo $overdue ? '⚠ ' : ''; ?>
                                    <?php echo $task->due_date ? date('d M Y', strtotime($task->due_date)) : '—'; ?>
                                </p>
                            </div>
                            <div class="col-6">
                                <p class="text-white-50 small text-uppercase mb-1">Department</p>
                                <p class="text-white mb-0"><?php echo $task->dept_name ?: '—'; ?></p>
                            </div>
                            <div class="col-12">
                                <p class="text-white-50 small text-uppercase mb-1">Created</p>
                                <p class="text-white mb-0 small"><?php echo date('d M Y, h:i A', strtotime($task->created_at)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Followup column -->
            <div class="col-lg-7">
                <!-- Add Followup form -->
                <div class="card bg-dark border-secondary mb-4">
                    <div class="card-header bg-black border-secondary py-3">
                        <h5 class="mb-0 text-white"><i class="fas fa-plus-circle me-2 text-primary"></i>Add Follow-up</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?php echo URLROOT; ?>/admin/add_followup/<?php echo $task->id; ?>" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-white-50">Update Note <span class="text-danger">*</span></label>
                                <textarea name="note" rows="3" class="form-control bg-black text-white border-secondary" required
                                          placeholder="What happened? What's the update?"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-white-50">Change Status (optional)</label>
                                <select name="new_status" class="form-select bg-black text-white border-secondary">
                                    <option value="">— Keep current status —</option>
                                    <option value="pending"     <?php echo $task->status=='pending'     ?'selected':''; ?>>⏳ Pending</option>
                                    <option value="in_progress" <?php echo $task->status=='in_progress' ?'selected':''; ?>>🔵 In Progress</option>
                                    <option value="completed"   <?php echo $task->status=='completed'   ?'selected':''; ?>>✅ Completed</option>
                                    <option value="cancelled"   <?php echo $task->status=='cancelled'   ?'selected':''; ?>>❌ Cancelled</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill btn-glow">
                                <i class="fas fa-paper-plane me-2"></i>Submit Follow-up
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Followup Timeline -->
                <div class="card bg-dark border-secondary">
                    <div class="card-header bg-black border-secondary py-3">
                        <h5 class="mb-0 text-white">
                            <i class="fas fa-history me-2 text-primary"></i>
                            Follow-up History (<?php echo count($data['followups']); ?>)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if(empty($data['followups'])): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-comment-slash display-4 text-secondary mb-3"></i>
                                <p class="text-white-50">No followups yet. Add the first one above.</p>
                            </div>
                        <?php else: ?>
                        <div class="p-4">
                            <div class="position-relative ps-4" style="border-left: 2px solid rgba(13,110,253,0.3);">
                                <?php foreach($data['followups'] as $fu): ?>
                                <div class="mb-4 position-relative">
                                    <!-- Timeline dot -->
                                    <div class="position-absolute rounded-circle bg-primary"
                                         style="width:12px;height:12px;left:-23px;top:4px;"></div>
                                    
                                    <div class="card bg-black border-secondary p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold text-white small"><?php echo htmlspecialchars($fu->updater_name); ?></span>
                                            <span class="text-white-50 small"><?php echo date('d M Y, h:i A', strtotime($fu->created_at)); ?></span>
                                        </div>
                                        <p class="text-white-50 mb-1"><?php echo nl2br(htmlspecialchars($fu->note)); ?></p>
                                        <?php if($fu->status_change): ?>
                                        <?php $sc = $statusBadges[$fu->status_change] ?? ['secondary','text-white','circle']; ?>
                                        <div class="mt-2">
                                            <span class="badge bg-<?php echo $sc[0]; ?> <?php echo $sc[1]; ?> small">
                                                Status → <?php echo ucwords(str_replace('_',' ',$fu->status_change)); ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
