<?php
/**
 * Admin Sidebar Partial
 * Usage: include from any admin view, pass $sidebarModules and $activePage
 */
$sidebarModules = $sidebarModules ?? [];
$activePage = $activePage ?? '';
?>
<nav id="admin-sidebar" class="d-flex flex-column bg-black border-end border-secondary" style="min-height:100vh; width:260px; min-width:200px; position:sticky; top:0; height:100vh; overflow-y:auto;">
    <div class="px-4 py-4 border-bottom border-secondary">
        <a href="<?php echo URLROOT; ?>/admin/index" class="text-decoration-none">
            <h5 class="text-gradient fw-bold mb-0">AVISHKAR '26</h5>
            <small class="text-white-50">
                <?php if(isSuperAdmin()): ?>
                    <i class="fas fa-shield-alt text-warning me-1"></i>Super Admin
                <?php else: ?>
                    <i class="fas fa-user-cog text-primary me-1"></i>Admin Panel
                <?php endif; ?>
            </small>
        </a>
    </div>

    <div class="px-3 py-3 flex-grow-1">
        <p class="text-white-50 text-uppercase small letter-spacing-1 px-2 mb-2">Navigation</p>
        <ul class="nav flex-column gap-1">
            <?php foreach($sidebarModules as $mod): ?>
                <?php $isActive = ($activePage === $mod->module_key); ?>
                <li class="nav-item">
                    <a href="<?php echo URLROOT . $mod->route; ?>" 
                       class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 <?php echo $isActive ? 'bg-primary text-white fw-bold' : 'text-white-50'; ?>"
                       style="transition: background 0.2s, color 0.2s;">
                        <i class="<?php echo $mod->icon; ?> fa-fw"></i>
                        <span><?php echo $mod->module_name; ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="px-3 py-3 border-top border-secondary">
        <div class="d-flex align-items-center gap-2 mb-2">
            <?php
            $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['user_name']) . '&background=0d6efd&color=fff&size=40';
            ?>
            <img src="<?php echo $avatarUrl; ?>" class="rounded-circle" width="36" height="36" alt="avatar">
            <div class="overflow-hidden">
                <p class="text-white mb-0 small fw-bold text-truncate"><?php echo $_SESSION['user_name']; ?></p>
                <p class="text-white-50 mb-0" style="font-size:0.7rem;"><?php echo ucfirst(str_replace('_', ' ', $_SESSION['user_role'])); ?></p>
            </div>
        </div>
        <a href="<?php echo URLROOT; ?>/users/logout" class="btn btn-outline-danger btn-sm w-100 rounded-pill">
            <i class="fas fa-sign-out-alt me-1"></i> Logout
        </a>
    </div>
</nav>
