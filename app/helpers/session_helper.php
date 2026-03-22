<?php
// Session Helper
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Flash message helper
// EXAMPLE - flash('register_success', 'You are now registered');
// DISPLAY IN VIEW - echo flash('register_success');
function flash($name = '', $message = '', $class = 'alert alert-success'){
    if(!empty($name)){
        if(!empty($message) && empty($_SESSION[$name])){
            if(!empty($_SESSION[$name])){
                unset($_SESSION[$name]);
            }

            if(!empty($_SESSION[$name. '_class'])){
                unset($_SESSION[$name. '_class']);
            }

            $_SESSION[$name] = $message;
            $_SESSION[$name. '_class'] = $class;
        } elseif(empty($message) && !empty($_SESSION[$name])){
            $class = !empty($_SESSION[$name. '_class']) ? $_SESSION[$name. '_class'] : '';
            echo '<div class="'.$class.'" id="msg-flash">'.$_SESSION[$name].'</div>';
            unset($_SESSION[$name]);
            unset($_SESSION[$name. '_class']);
        }
    }
}

function isLoggedIn(){
    if(isset($_SESSION['user_id'])){
        return true;
    } else {
        return false;
    }
}

function isAdmin(){
    if(isset($_SESSION['user_role']) && ($_SESSION['user_role'] == 'admin' || $_SESSION['user_role'] == 'super_admin')){
        return true;
    } else {
        return false;
    }
}

function isSuperAdmin(){
    if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'super_admin'){
        return true;
    } else {
        return false;
    }
}

/**
 * Returns the current admin's hierarchy tier (1–5).
 * Super Admin = 1, Volunteer = 5.
 * Result is cached in $_SESSION['user_tier'] after first call.
 */
function getAdminTier() {
    if(isSuperAdmin()) { return 1; }
    if(isset($_SESSION['user_tier'])) { return (int)$_SESSION['user_tier']; }

    // Query team_members to find this user's tier
    try {
        require_once APPROOT . '/config/config.php';
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME, DB_USER, DB_PASS);
        $st  = $pdo->prepare('SELECT tr.tier FROM team_members tm
                               JOIN team_roles tr ON tm.role_id = tr.id
                               WHERE tm.user_id = ? AND tm.is_active = 1 LIMIT 1');
        $st->execute([$_SESSION['user_id']]);
        $row = $st->fetch(PDO::FETCH_OBJ);
        $tier = $row ? (int)$row->tier : 5;
    } catch(Exception $e) {
        $tier = 5;
    }

    $_SESSION['user_tier'] = $tier;
    return $tier;
}

/**
/**
 * Returns true if the current user's tier is LESS THAN OR EQUAL TO $targetTier.
 * This allows Event Co-ordinators (Tier 2) to add other Tier 2s to the team, as well as Tiers 3,4,5.
 */
function canManageTier($targetTier) {
    if(isSuperAdmin()) return true; // Super Admins can manage everyone
    $myTier = getAdminTier();
    return $myTier <= (int)$targetTier;
}
