<?php
// Partial: quick_actions.php
?>
<div class="card bg-dark border-secondary h-100">
    <div class="card-header bg-black border-secondary py-3">
        <h5 class="mb-0 text-white"><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
    </div>
    <div class="card-body d-flex flex-column gap-2 p-3">
        <?php
        $actions = [
            ['icon'=>'fas fa-user-plus',      'label'=>'Create Admin',         'href'=>'/admin/manage_admins', 'color'=>'#0d6efd'],
            ['icon'=>'fas fa-calendar-plus',  'label'=>'Add Event',            'href'=>'/admin/add_event',     'color'=>'#0dcaf0'],
            ['icon'=>'fas fa-tasks',          'label'=>'Assign Task',          'href'=>'/admin/tasks',         'color'=>'#20c997'],
            ['icon'=>'fas fa-wallet',         'label'=>'View Accounts',        'href'=>'/admin/accounts',      'color'=>'#ffc107'],
            ['icon'=>'fas fa-file-csv',       'label'=>'Export Registrations', 'href'=>'/admin/export_registrations', 'color'=>'#198754'],
            ['icon'=>'fas fa-sitemap',        'label'=>'Manage Team',          'href'=>'/admin/team_management','color'=>'#6f42c1'],
        ];
        foreach($actions as $a):
        ?>
        <a href="<?php echo URLROOT . $a['href']; ?>"
           class="d-flex align-items-center gap-3 p-3 rounded-3 text-decoration-none border border-secondary"
           style="background:rgba(255,255,255,.03); transition:.15s;"
           onmouseover="this.style.background='rgba(255,255,255,.07)'"
           onmouseout="this.style.background='rgba(255,255,255,.03)'">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:36px;height:36px;background:<?php echo $a['color']; ?>1a;">
                <i class="<?php echo $a['icon']; ?> small" style="color:<?php echo $a['color']; ?>"></i>
            </div>
            <span class="text-white small fw-bold"><?php echo $a['label']; ?></span>
            <i class="fas fa-chevron-right text-white-50 small ms-auto"></i>
        </a>
        <?php endforeach; ?>
    </div>
</div>
