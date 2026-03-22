<?php
// Partial: my_tasks.php
$tasks = $data['recent_tasks'] ?? [];
$priorityColors = ['urgent'=>'#dc3545','high'=>'#fd7e14','medium'=>'#ffc107','low'=>'#198754'];
$statusColors   = ['pending'=>'warning','in_progress'=>'primary','completed'=>'success','cancelled'=>'danger'];
?>
<div class="card bg-dark border-secondary">
    <div class="card-header bg-black border-secondary d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 text-white"><i class="fas fa-tasks me-2 text-primary"></i>Active Tasks</h5>
        <a href="<?php echo URLROOT; ?>/admin/tasks" class="btn btn-sm btn-outline-primary rounded-pill">All Tasks</a>
    </div>
    <div class="card-body p-0">
        <?php if(empty($tasks)): ?>
            <div class="text-center py-5">
                <i class="fas fa-check-circle display-4 text-secondary mb-2"></i>
                <p class="text-white-50">No active tasks right now.</p>
            </div>
        <?php else: ?>
        <?php foreach($tasks as $t): ?>
        <?php $overdue = $t->due_date && $t->status !== 'completed' && strtotime($t->due_date) < time(); ?>
        <a href="<?php echo URLROOT; ?>/admin/task_detail/<?php echo $t->id; ?>"
           class="d-flex align-items-start gap-3 p-3 border-bottom border-secondary text-decoration-none hover-card"
           style="transition:.15s;">
            <!-- Priority bar -->
            <div class="flex-shrink-0 mt-1" style="width:4px; height:40px; border-radius:4px;
                 background:<?php echo $priorityColors[$t->priority] ?? '#6c757d'; ?>;"></div>
            <div class="flex-grow-1 min-w-0">
                <p class="fw-bold text-white mb-1 text-truncate"><?php echo htmlspecialchars($t->title); ?></p>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="badge bg-<?php echo $statusColors[$t->status] ?? 'secondary'; ?> small">
                        <?php echo ucwords(str_replace('_',' ',$t->status)); ?>
                    </span>
                    <span class="text-white-50 small" style="font-size:.72rem;">→ <?php echo htmlspecialchars($t->assignee_name); ?></span>
                    <?php if($t->due_date): ?>
                    <span class="small <?php echo $overdue ? 'text-danger fw-bold' : 'text-white-50'; ?>" style="font-size:.72rem;">
                        <?php echo $overdue ? '⚠ ' : ''; ?><?php echo date('d M', strtotime($t->due_date)); ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
