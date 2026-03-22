<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('admin_success'); ?>

        <?php
        // Determine which "view" to render based on accessible modules
        $modKeys = array_map(fn($m) => $m->module_key, $data['sidebar_modules']);
        $isSuperA = isSuperAdmin();

        // Decide dashboard type
        $isEventCore = $data['user_tier'] == 2;
        $isTeamLead  = $data['user_tier'] == 3;
        $isDeptCoord = $data['user_tier'] == 4;
        $isVolunteer = $data['user_tier'] == 5;
        ?>

        <!-- ══════ SUPER ADMIN DASHBOARD ══════ -->
        <?php if($isSuperA): ?>

        <div class="d-flex align-items-center justify-content-between mb-5">
            <div>
                <h1 class="fw-bold text-white mb-1 display-6">AVISHKAR '26 Command Centre</h1>
                <p class="text-white-50 mb-0">Full system control — <strong class="text-warning">Super Admin</strong></p>
            </div>
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                <i class="fas fa-shield-alt me-1"></i> Super Admin
            </span>
        </div>

        <!-- 4-col stats -->
        <div class="row g-4 mb-4">
            <?php
            $stats = [
                ['label'=>'Total Users',     'val'=>$data['users_count'],         'icon'=>'fas fa-users',        'color'=>'#0d6efd', 'link'=>'users'],
                ['label'=>'Events',          'val'=>$data['events_count'],        'icon'=>'fas fa-calendar-alt', 'color'=>'#0dcaf0', 'link'=>'events'],
                ['label'=>'Registrations',   'val'=>$data['registrations_count'], 'icon'=>'fas fa-ticket-alt',   'color'=>'#198754', 'link'=>'registrations'],
                ['label'=>'Payments',        'val'=>$data['payments_count'],      'icon'=>'fas fa-rupee-sign',   'color'=>'#ffc107', 'link'=>'payments'],
                ['label'=>'Team Members',    'val'=>$data['team_count'],          'icon'=>'fas fa-sitemap',      'color'=>'#6f42c1', 'link'=>'team_management'],
                ['label'=>'Open Tasks',      'val'=>$data['open_tasks'],          'icon'=>'fas fa-tasks',        'color'=>'#20c997', 'link'=>'tasks'],
                ['label'=>'Admins',          'val'=>$data['admin_count'],         'icon'=>'fas fa-user-shield',  'color'=>'#fd7e14', 'link'=>'manage_admins'],
                ['label'=>'Contacts',        'val'=>$data['contacts_count'],      'icon'=>'fas fa-envelope',     'color'=>'#e83e8c', 'link'=>'contacts'],
            ];
            foreach($stats as $s):
            ?>
            <div class="col-sm-6 col-xl-3">
                <a href="<?php echo URLROOT; ?>/admin/<?php echo $s['link']; ?>" class="card bg-dark border-secondary hover-card text-decoration-none d-block h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:<?php echo $s['color']; ?>1a;">
                            <i class="<?php echo $s['icon']; ?> fs-5" style="color:<?php echo $s['color']; ?>;"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small text-uppercase letter-spacing-1 mb-0" style="font-size:.7rem;"><?php echo $s['label']; ?></p>
                            <h3 class="text-white fw-bold mb-0"><?php echo $s['val']; ?></h3>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Recent regs + Quick Actions -->
        <div class="row g-4">
            <div class="col-lg-8">
                <?php include APPROOT . '/views/admin/partials/recent_registrations.php'; ?>
            </div>
            <div class="col-lg-4">
                <?php include APPROOT . '/views/admin/partials/quick_actions.php'; ?>
            </div>
        </div>

        <!-- ══════ EVENT CORE ADMIN DASHBOARD (Tier 2) ══════ -->
        <?php elseif($isEventCore): ?>

        <div class="mb-5">
            <h1 class="fw-bold text-white mb-1">Event Operations Hub</h1>
            <p class="text-white-50 mb-0">
                <span style="color:<?php echo $data['user_role_color']; ?>">
                    <i class="<?php echo $data['user_role_icon']; ?> me-1"></i>
                    <?php echo $data['user_role_name'] ?? 'Event Core Admin'; ?>
                </span>
                &mdash; Full event control across all departments
            </p>
        </div>

        <div class="row g-4 mb-4">
            <?php
            $estats = [
                ['label'=>'Total Events',   'val'=>$data['events_count'],        'icon'=>'fas fa-calendar-alt', 'color'=>'#0dcaf0'],
                ['label'=>'Registrations',  'val'=>$data['registrations_count'], 'icon'=>'fas fa-ticket-alt',   'color'=>'#198754'],
                ['label'=>'Payments',       'val'=>$data['payments_count'],      'icon'=>'fas fa-rupee-sign',   'color'=>'#ffc107'],
                ['label'=>'Team Members',   'val'=>$data['team_count'],          'icon'=>'fas fa-sitemap',      'color'=>'#6f42c1'],
            ];
            foreach($estats as $s):
            ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card bg-dark border-secondary hover-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:50px;height:50px;background:<?php echo $s['color']; ?>1a;">
                            <i class="<?php echo $s['icon']; ?> fs-5" style="color:<?php echo $s['color']; ?>;"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small mb-0" style="font-size:.72rem; text-transform:uppercase;"><?php echo $s['label']; ?></p>
                            <h3 class="text-white fw-bold mb-0"><?php echo $s['val']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Task overview for Event Core -->
        <div class="row g-4">
            <div class="col-lg-8">
                <?php include APPROOT . '/views/admin/partials/recent_registrations.php'; ?>
            </div>
            <div class="col-lg-4">
                <?php include APPROOT . '/views/admin/partials/my_tasks.php'; ?>
            </div>
        </div>

        <!-- ══════ TEAM LEAD DASHBOARD (Tier 3) ══════ -->
        <?php elseif($isTeamLead): ?>

        <div class="mb-5">
            <h1 class="fw-bold text-white mb-1">Team Lead Dashboard</h1>
            <p class="text-white-50 mb-0">
                <span style="color:#20c997;"><i class="fas fa-sitemap me-1"></i>Team Lead</span>
                &mdash; Monitor your team and track assigned tasks
            </p>
        </div>

        <div class="row g-4 mb-4">
            <?php
            $counts = $data['task_counts'];
            $tstats = [
                ['label'=>'Pending Tasks',      'val'=>$counts['pending']??0,     'icon'=>'fas fa-clock',        'color'=>'#ffc107'],
                ['label'=>'In Progress',        'val'=>$counts['in_progress']??0, 'icon'=>'fas fa-spinner',      'color'=>'#0d6efd'],
                ['label'=>'Completed Tasks',    'val'=>$counts['completed']??0,   'icon'=>'fas fa-check-circle', 'color'=>'#198754'],
                ['label'=>'Team Members',       'val'=>$data['team_count'],       'icon'=>'fas fa-users',        'color'=>'#6f42c1'],
            ];
            foreach($tstats as $s):
            ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card bg-dark border-secondary hover-card">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:50px;height:50px;background:<?php echo $s['color']; ?>1a;">
                            <i class="<?php echo $s['icon']; ?> fs-5" style="color:<?php echo $s['color']; ?>;"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small mb-0" style="font-size:.72rem; text-transform:uppercase;"><?php echo $s['label']; ?></p>
                            <h3 class="text-white fw-bold mb-0"><?php echo $s['val']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php include APPROOT . '/views/admin/partials/my_tasks.php'; ?>

        <!-- ══════ DEPT COORDINATOR DASHBOARD (Tier 4) ══════ -->
        <?php elseif($isDeptCoord): ?>

        <div class="mb-5">
            <h1 class="fw-bold text-white mb-1">Department Dashboard</h1>
            <p class="text-white-50 mb-0">
                <span style="color:#fd7e14;"><i class="fas fa-university me-1"></i><?php echo $data['user_role_name'] ?? 'Dept Coordinator'; ?></span>
                <?php if(!empty($data['my_departments'])): ?>
                    &mdash; <?php echo implode(', ', array_map(fn($d) => $d->name, $data['my_departments'])); ?>
                <?php endif; ?>
            </p>
        </div>

        <div class="row g-4 mb-4">
            <?php
            $dstats = [
                ['label'=>'My Dept Events', 'val'=>$data['events_count'],        'icon'=>'fas fa-calendar-alt', 'color'=>'#0dcaf0'],
                ['label'=>'Registrations',  'val'=>$data['registrations_count'], 'icon'=>'fas fa-ticket-alt',   'color'=>'#198754'],
                ['label'=>'Open Tasks',     'val'=>$data['open_tasks'],          'icon'=>'fas fa-tasks',        'color'=>'#ffc107'],
                ['label'=>'Accounts',       'val'=>count($data['my_departments']??[]),'icon'=>'fas fa-wallet',  'color'=>'#fd7e14'],
            ];
            foreach($dstats as $s):
            ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card bg-dark border-secondary hover-card">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:50px;height:50px;background:<?php echo $s['color']; ?>1a;">
                            <i class="<?php echo $s['icon']; ?> fs-5" style="color:<?php echo $s['color']; ?>;"></i>
                        </div>
                        <div>
                            <p class="text-white-50 small mb-0" style="font-size:.72rem; text-transform:uppercase;"><?php echo $s['label']; ?></p>
                            <h3 class="text-white fw-bold mb-0"><?php echo $s['val']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php include APPROOT . '/views/admin/partials/my_tasks.php'; ?>

        <!-- ══════ VOLUNTEER / DEFAULT DASHBOARD ══════ -->
        <?php else: ?>

        <div class="mb-5">
            <h1 class="fw-bold text-white mb-1">My Dashboard</h1>
            <p class="text-white-50 mb-0"><i class="fas fa-hand-holding-heart me-1"></i>Volunteer — AVISHKAR '26</p>
        </div>
        <?php include APPROOT . '/views/admin/partials/my_tasks.php'; ?>

        <?php endif; ?>

    </main>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
