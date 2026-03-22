<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('task_success'); ?>
        <?php flash('task_error'); ?>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h1 class="fw-bold text-white mb-1">Tasks</h1>
                <p class="text-white-50 mb-0">Assign, track and follow up on team tasks.</p>
            </div>
            <button class="btn btn-primary rounded-pill px-4 btn-glow" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                <i class="fas fa-plus me-2"></i>Assign Task
            </button>
        </div>

        <!-- Status summary pills -->
        <?php
        $counts   = $data['task_counts'];
        $statuses = [
            'pending'     => ['label'=>'Pending',     'color'=>'#ffc107', 'icon'=>'fas fa-clock'],
            'in_progress' => ['label'=>'In Progress', 'color'=>'#0d6efd', 'icon'=>'fas fa-spinner'],
            'completed'   => ['label'=>'Completed',   'color'=>'#198754', 'icon'=>'fas fa-check-circle'],
            'cancelled'   => ['label'=>'Cancelled',   'color'=>'#dc3545', 'icon'=>'fas fa-times-circle'],
        ];
        ?>
        <div class="row g-3 mb-4">
            <?php foreach($statuses as $key => $s): ?>
            <div class="col-6 col-xl-3">
                <a href="<?php echo URLROOT; ?>/admin/tasks?status=<?php echo $key; ?>"
                   class="card text-decoration-none border-secondary hover-card <?php echo $data['status_filter']==$key ? 'border-primary' : 'bg-dark'; ?>">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <i class="<?php echo $s['icon']; ?> fs-4 flex-shrink-0" style="color:<?php echo $s['color']; ?>"></i>
                        <div>
                            <p class="text-white-50 small mb-0 text-uppercase letter-spacing-1"><?php echo $s['label']; ?></p>
                            <h3 class="fw-bold text-white mb-0"><?php echo $counts[$key]; ?></h3>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Filter bar -->
        <form method="GET" action="<?php echo URLROOT; ?>/admin/tasks" class="card bg-dark border-secondary p-3 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label text-white-50 small text-uppercase">Status</label>
                    <select name="status" class="form-select bg-black text-white border-secondary">
                        <option value="">All</option>
                        <?php foreach($statuses as $k => $s): ?>
                            <option value="<?php echo $k; ?>" <?php echo $data['status_filter']==$k ? 'selected' : ''; ?>><?php echo $s['label']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-white-50 small text-uppercase">Priority</label>
                    <select name="priority" class="form-select bg-black text-white border-secondary">
                        <option value="">All</option>
                        <?php foreach(['urgent'=>'🔴 Urgent','high'=>'🟠 High','medium'=>'🟡 Medium','low'=>'🟢 Low'] as $p=>$l): ?>
                            <option value="<?php echo $p; ?>" <?php echo $data['priority_filter']==$p ? 'selected' : ''; ?>><?php echo $l; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white-50 small text-uppercase">Assignee</label>
                    <select name="assignee" class="form-select bg-black text-white border-secondary">
                        <option value="">All Members</option>
                        <?php foreach($data['all_members'] as $m): ?>
                            <option value="<?php echo $m->id; ?>" <?php echo $data['assignee_filter']==$m->id ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m->name); ?> — <?php echo $m->role_name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill flex-grow-1"><i class="fas fa-filter me-1"></i>Filter</button>
                    <a href="<?php echo URLROOT; ?>/admin/tasks" class="btn btn-outline-secondary rounded-pill"><i class="fas fa-times"></i></a>
                </div>
            </div>
        </form>

        <p class="text-white-50 small mb-2"><i class="fas fa-list me-1"></i><?php echo count($data['tasks']); ?> task(s) found</p>

        <!-- Tasks Table -->
        <div class="card bg-dark border-secondary">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead class="text-uppercase small text-white-50">
                            <tr>
                                <th class="ps-4">Task</th>
                                <th>Assigned To</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($data['tasks'])): ?>
                                <tr><td colspan="6" class="text-center py-5 text-white-50">No tasks match your filters.</td></tr>
                            <?php else: ?>
                            <?php
                            $priorityBadges = [
                                'urgent' => ['🔴', 'danger'],
                                'high'   => ['🟠', 'warning'],
                                'medium' => ['🟡', 'info'],
                                'low'    => ['🟢', 'secondary'],
                            ];
                            $statusBadges = [
                                'pending'     => ['warning', 'text-dark', 'clock'],
                                'in_progress' => ['primary', 'text-white', 'spinner fa-spin'],
                                'completed'   => ['success', 'text-white', 'check-circle'],
                                'cancelled'   => ['danger',  'text-white', 'times-circle'],
                            ];
                            foreach($data['tasks'] as $task):
                                $pb = $priorityBadges[$task->priority] ?? ['⚪', 'secondary'];
                                $sb = $statusBadges[$task->status] ?? ['secondary', 'text-white', 'circle'];
                                $overdue = ($task->due_date && $task->status !== 'completed' && $task->status !== 'cancelled' && strtotime($task->due_date) < time());
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <a href="<?php echo URLROOT; ?>/admin/task_detail/<?php echo $task->id; ?>"
                                       class="fw-bold text-white text-decoration-none hover-glow">
                                        <?php echo htmlspecialchars($task->title); ?>
                                    </a>
                                </td>
                                <td>
                                    <span class="fw-bold text-white small"><?php echo htmlspecialchars($task->assignee_name); ?></span><br>
                                    <span class="small" style="color:<?php echo $task->color; ?>; font-size:.7rem;"><?php echo $task->role_name; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $pb[1]; ?> rounded-pill">
                                        <?php echo $pb[0]; ?> <?php echo ucfirst($task->priority); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $sb[0]; ?> <?php echo $sb[1]; ?>">
                                        <i class="fas fa-<?php echo $sb[2]; ?> me-1"></i><?php echo ucwords(str_replace('_',' ',$task->status)); ?>
                                    </span>
                                </td>
                                <td class="<?php echo $overdue ? 'text-danger fw-bold' : 'text-white-50'; ?> small">
                                    <?php if($task->due_date): ?>
                                        <?php echo $overdue ? '⚠ ' : ''; ?><?php echo date('d M Y', strtotime($task->due_date)); ?>
                                    <?php else: ?>
                                        <span class="text-white-50">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?php echo URLROOT; ?>/admin/task_detail/<?php echo $task->id; ?>"
                                       class="btn btn-sm btn-outline-primary rounded-pill me-1">
                                        <i class="fas fa-eye me-1"></i>Details
                                    </a>
                                    <?php if(isSuperAdmin()): ?>
                                    <a href="<?php echo URLROOT; ?>/admin/delete_task/<?php echo $task->id; ?>"
                                       class="btn btn-sm btn-outline-danger rounded-pill"
                                       onclick="return confirm('Delete this task?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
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
    </main>
</div>

<!-- Assign Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-secondary text-white">
      <div class="modal-header bg-black border-secondary">
        <h5 class="modal-title"><i class="fas fa-tasks me-2 text-primary"></i>Assign New Task</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo URLROOT; ?>/admin/add_task" method="POST">
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label text-white-50">Task Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control bg-black text-white border-secondary" required
                           placeholder="e.g. Setup registration desk for Day 1">
                </div>
                <div class="col-12">
                    <label class="form-label text-white-50">Description</label>
                    <textarea name="description" rows="3" class="form-control bg-black text-white border-secondary"
                              placeholder="Optional — detailed instructions, resources, etc."></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">Assign To <span class="text-danger">*</span></label>
                    <select name="assigned_to" class="form-select bg-black text-white border-secondary" required>
                        <option value="">— Select team member —</option>
                        <?php 
                        $myTier = getAdminTier();
                        foreach($data['all_members'] as $m): 
                            if($m->tier < $myTier && !isSuperAdmin()) continue;
                        ?>
                            <option value="<?php echo $m->id; ?>"><?php echo htmlspecialchars($m->name); ?> — <?php echo $m->role_name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-white-50">Priority</label>
                    <select name="priority" class="form-select bg-black text-white border-secondary">
                        <option value="medium">🟡 Medium</option>
                        <option value="urgent">🔴 Urgent</option>
                        <option value="high">🟠 High</option>
                        <option value="low">🟢 Low</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-white-50">Due Date</label>
                    <input type="date" name="due_date" class="form-control bg-black text-white border-secondary">
                </div>
            </div>
        </div>
        <div class="modal-footer border-secondary">
            <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary rounded-pill btn-glow">Assign Task</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
