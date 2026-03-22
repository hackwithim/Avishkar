<?php
class Admin extends Controller {
    private $userModel;
    private $eventModel;
    private $registrationModel;
    private $paymentModel;
    private $contactModel;
    private $adminModuleModel;
    private $db;

    public function __construct() {
        if(!isLoggedIn() || !isAdmin()){
            redirect('users/login');
        }
        $this->userModel           = $this->model('User');
        $this->eventModel          = $this->model('Event');
        $this->registrationModel   = $this->model('Registration');
        $this->paymentModel        = $this->model('Payment');
        $this->contactModel        = $this->model('Contact');
        $this->adminModuleModel    = $this->model('AdminModule');
        $this->documentModel       = $this->model('Document');
        $this->sponsorModel        = $this->model('Sponsor');
    }

    // ─── Common helper to get sidebar modules ───────────────────────────
    private function getSidebarModules() {
        if(isSuperAdmin()) {
            return $this->adminModuleModel->getAllModules();
        }
        $mods = $this->adminModuleModel->getUserModules($_SESSION['user_id']);
        // Always prepend Dashboard if not already present
        $hasDb = false;
        foreach($mods as $m) { if($m->module_key === 'dashboard') { $hasDb = true; break; } }
        if(!$hasDb) {
            $all = $this->adminModuleModel->getAllModules();
            foreach($all as $m) {
                if($m->module_key === 'dashboard') { array_unshift($mods, $m); break; }
            }
        }
        return $mods;
    }

    // ─── Access gate for non-super admins ───────────────────────────────
    private function requireModule($moduleKey) {
        if(!isSuperAdmin() && !$this->adminModuleModel->hasAccess($_SESSION['user_id'], $moduleKey)) {
            die('<div style="text-align:center;padding:80px;color:#fff;font-family:Inter,sans-serif"><h2 style="color:#ef4444">Access Denied</h2><p>You do not have permission to access this module.</p><a href="' . URLROOT . '/admin/index" style="color:#0d6efd">← Go Back</a></div>');
        }
    }

    // ─── Dashboard ───────────────────────────────────────────────────────
    public function index() {
        $teamModel    = $this->model('TeamMember');
        $taskModel    = $this->model('Task');
        $accountModel = $this->model('Account');

        // ── Determine the user's team tier ──────────────────────────────
        // Check if this admin is linked to a team_member row
        $userTier      = isSuperAdmin() ? 1 : 5; // default to volunteer if no team role
        $userRoleName  = isSuperAdmin() ? 'Super Admin' : 'Admin';
        $userRoleColor = isSuperAdmin() ? '#ffc107' : '#6c757d';
        $userRoleIcon  = isSuperAdmin() ? 'fas fa-shield-alt' : 'fas fa-user-cog';

        if(!isSuperAdmin()) {
            // Try to find team_member linked to this user
            $this->db = new Database;
            $this->db->query('SELECT tm.*, tr.tier, tr.role_name, tr.color, tr.icon, tr.role_key
                              FROM team_members tm
                              JOIN team_roles tr ON tm.role_id = tr.id
                              WHERE tm.user_id = :uid AND tm.is_active = 1 LIMIT 1');
            $this->db->bind(':uid', $_SESSION['user_id']);
            $tmRow = $this->db->single();

            if($tmRow) {
                $userTier      = $tmRow->tier;
                $userRoleName  = $tmRow->role_name;
                $userRoleColor = $tmRow->color;
                $userRoleIcon  = $tmRow->icon;
            }

            // Auto-grant permissions if admin has none (first login)
            $existingPerms = $this->adminModuleModel->getUserModuleIds($_SESSION['user_id']);
            if(empty($existingPerms)) {
                // Grant based on tier
                if($userTier <= 2) {
                    // Event Core — full event module access except manage_admins
                    $this->adminModuleModel->grantModulesByKeys($_SESSION['user_id'], [
                        'dashboard','events','registrations','payments','team_management','tasks','accounts','documents','sponsors'
                    ]);
                } elseif($userTier == 3) {
                    // Team Lead
                    $this->adminModuleModel->grantModulesByKeys($_SESSION['user_id'], [
                        'dashboard','team_management','tasks'
                    ]);
                } elseif($userTier == 4) {
                    // Dept Coordinator
                    $this->adminModuleModel->grantModulesByKeys($_SESSION['user_id'], [
                        'dashboard','events','registrations','accounts','tasks'
                    ]);
                } else {
                    // Volunteer — tasks only
                    $this->adminModuleModel->grantModulesByKeys($_SESSION['user_id'], [
                        'dashboard','tasks'
                    ]);
                }
            }
        }

        // ── Gather stats based on role ────────────────────────────────────
        $taskCounts  = $taskModel->countByStatus();
        $tierCounts  = $teamModel->countByTier();
        $teamTotal   = array_sum($tierCounts);

        $myDepts = [];
        if(!isSuperAdmin()) {
            $myDepts = $accountModel->getDepartmentsForUser($_SESSION['user_id']);
        }

        // Recent tasks (pending + in_progress)
        $recentTasks = $taskModel->getFilteredTasks('pending', '', 0);
        // Merge in_progress too
        $inProgress  = $taskModel->getFilteredTasks('in_progress', '', 0);
        $allActive   = array_slice(array_merge($recentTasks, $inProgress), 0, 8);

        // Admin count
        $adminCount = count($this->userModel->getAdmins());

        // Contacts count
        $contactsCount = 0;
        try { $contactsCount = count($this->contactModel->getMessages()); } catch(Exception $e) {}

        $data = [
            // Universal
            'users_count'         => count($this->userModel->getUsers()),
            'events_count'        => count($this->eventModel->getEvents()),
            'registrations_count' => count($this->registrationModel->getAllRegistrations()),
            'payments_count'      => count($this->paymentModel->getPayments()),
            'recent_registrations'=> $this->registrationModel->getRecentRegistrations(5),
            'team_count'          => $teamTotal,
            'admin_count'         => $adminCount,
            'contacts_count'      => $contactsCount,
            'open_tasks'          => ($taskCounts['pending'] ?? 0) + ($taskCounts['in_progress'] ?? 0),
            'task_counts'         => $taskCounts,
            'recent_tasks'        => $allActive,
            'my_departments'      => $myDepts,
            // Role info for dashboard rendering
            'user_tier'           => $userTier,
            'user_role_name'      => $userRoleName,
            'user_role_color'     => $userRoleColor,
            'user_role_icon'      => $userRoleIcon,
            // Sidebar
            'sidebar_modules'     => $this->getSidebarModules(),
            'active_page'         => 'dashboard',
        ];
        $this->view('admin/dashboard', $data);
    }

    // ─── Users ───────────────────────────────────────────────────────────
    public function users() {
        $this->requireModule('users');
        $data = [
            'users'          => $this->userModel->getUsers(),
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'users',
        ];
        $this->view('admin/users', $data);
    }

    public function edit_user($id) {
        $this->requireModule('users');
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone'])
            ];
            // Reusing updateProfile method (Wait, updateProfile only updates name/phone by ID? I need to use a general update method or write a direct one)
            // I'll directly update here to save having to modify User model if it doesn't support email updates yet.
            $this->db = new Database;
            $this->db->query('UPDATE users SET name = :name, email = :email, phone = :phone WHERE id = :id');
            $this->db->bind(':name', $data['name']);
            $this->db->bind(':email', $data['email']);
            $this->db->bind(':phone', $data['phone']);
            $this->db->bind(':id', $data['id']);
            
            if($this->db->execute()) {
                flash('admin_success', 'User profile updated successfully.');
            } else {
                flash('admin_success', 'Error updating user profile.', 'alert alert-danger');
            }
        }
        redirect('admin/users');
    }

    public function delete_user($id) {
        $this->requireModule('users');
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $this->userModel->deleteUser($id);
            flash('admin_success', 'User permanently deleted from system.', 'alert alert-danger');
        }
        redirect('admin/users');
    }

    // ─── Events ──────────────────────────────────────────────────────────
    public function events() {
        $this->requireModule('events');
        $data = [
            'events'         => $this->eventModel->getEvents(),
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'events',
        ];
        $this->view('admin/events', $data);
    }

    public function add_event() {
        $this->requireModule('events');
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            if($this->eventModel->addEvent($_POST)){
                flash('event_added', 'Event Added Successfully');
                redirect('admin/events');
            } else { die('Something went wrong'); }
        }
        $data = ['sidebar_modules' => $this->getSidebarModules(), 'active_page' => 'events'];
        $this->view('admin/add_event', $data);
    }

    public function delete_event($id) {
        if(!isSuperAdmin()) { redirect('admin/index'); }
        $this->eventModel->deleteEvent($id);
        flash('event_deleted', 'Event deleted.', 'alert alert-danger');
        redirect('admin/events');
    }

    // ─── Registrations Module ────────────────────────────────────────────
    public function registrations() {
        $this->requireModule('registrations');

        $eventFilter = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;
        $statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';

        $registrations = $this->registrationModel->getFilteredRegistrations($eventFilter, $statusFilter, $search);
        $events = $this->eventModel->getEvents();
        $stats = $this->registrationModel->getRegistrationStats();

        $data = [
            'registrations'  => $registrations,
            'events'         => $events,
            'stats'          => $stats,
            'event_filter'   => $eventFilter,
            'status_filter'  => $statusFilter,
            'search'         => $search,
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'registrations',
            'user_tier'      => $this->userModel->getUserTier($_SESSION['user_id'])
        ];
        $this->view('admin/registrations', $data);
    }

    public function update_registration_status() {
        $this->requireModule('registrations');
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $regId  = (int)$_POST['registration_id'];
            $status = trim($_POST['status']);
            if($this->registrationModel->updateRegistrationStatus($regId, $status)) {
                flash('admin_success', 'Registration status updated safely to ' . $status . '.');
            } else {
                flash('admin_error', 'Operation failed.');
            }
            redirect('admin/registrations');
        }
    }

    public function delete_registration_action($id) {
        $this->requireModule('registrations');
        $tier = $this->userModel->getUserTier($_SESSION['user_id']);
        if (isSuperAdmin() || $tier <= 2) {
            if($this->registrationModel->deleteRegistration($id)) {
                flash('admin_success', 'Registration permanently removed.');
            } else {
                flash('admin_error', 'System error while attempting to delete.');
            }
        } else {
            flash('admin_error', 'Higher tier clearance required to delete registrations.');
        }
        redirect('admin/registrations');
    }

    public function export_registrations() {
        $this->requireModule('registrations');

        $eventFilter  = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;
        $statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';
        $search       = isset($_GET['search']) ? trim($_GET['search']) : '';

        $registrations = $this->registrationModel->getFilteredRegistrations($eventFilter, $statusFilter, $search);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="registrations_' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Name', 'Email', 'Event', 'Status', 'Payment ID', 'QR Code', 'Registered At']);
        foreach($registrations as $r) {
            fputcsv($out, [$r->id, $r->name, $r->email, $r->title, $r->status, $r->payment_id ?? 'Free', $r->qrcode_hash, $r->created_at]);
        }
        fclose($out);
        exit;
    }

    public function generate_pass($regId) {
        $this->requireModule('registrations');
        $reg = $this->registrationModel->getRegistrationById($regId);
        if(!$reg) { die('Registration not found'); }
        $data = [
            'reg'            => $reg,
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'registrations',
        ];
        $this->view('admin/pass', $data);
    }

    // ─── Payments ────────────────────────────────────────────────────────
    public function payments() {
        $this->requireModule('payments');
        $data = [
            'payments'       => $this->paymentModel->getPayments(),
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'payments',
        ];
        $this->view('admin/payments', $data);
    }

    // ─── Contacts ────────────────────────────────────────────────────────
    public function contacts() {
        $this->requireModule('contacts');
        $data = [
            'messages'       => $this->contactModel->getMessages(),
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'contacts',
        ];
        $this->view('admin/contacts', $data);
    }

    // ─── Manage Admins — any authority can manage lower-tier admins ───────
    public function manage_admins() {
        $this->requireModule('team_management');
        $myTier    = getAdminTier();
        $teamModel = $this->model('TeamMember');

        $data = [
            // Only show admins whose team tier is strictly > myTier
            'admins'           => $this->userModel->getAdminsAboveTier($myTier),
            'all_modules'      => $this->adminModuleModel->getAllModules(),
            'module_model'     => $this->adminModuleModel,
            // Roles that the current user is ALLOWED to assign
            'assignable_roles' => $teamModel->getRolesAboveTier($myTier),
            'departments'      => $this->model('Account')->getAllDepartments(),
            'current_tier'     => $myTier,
            'sidebar_modules'  => $this->getSidebarModules(),
            'active_page'      => 'manage_admins',
        ];
        $this->view('admin/manage_admins', $data);
    }

    public function create_admin() {
        $this->requireModule('team_management');
        if($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('admin/manage_admins'); }

        $myTier = getAdminTier();
        $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
        $name     = trim($_POST['name']);
        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);
        $roleId   = (int)($_POST['team_role_id'] ?? 0);
        $modules  = isset($_POST['modules']) ? $_POST['modules'] : [];

        // Verify the assigned role tier is manageable by myTier
        $teamModel = $this->model('TeamMember');
        if($roleId) {
            $roleRow = $teamModel->getRoleById($roleId);
            if(!$roleRow || !canManageTier($roleRow->tier)) {
                flash('admin_error', 'You cannot assign a role above your authority level.', 'alert alert-danger');
                redirect('admin/manage_admins');
                return;
            }
        }

        if(!$this->userModel->findUserByEmail($email)) {
            $userData = [
                'name'          => $name,
                'email'         => $email,
                'phone'         => '',
                'password'      => password_hash($password, PASSWORD_DEFAULT),
                'auth_provider' => 'manual',
                'profile_pic'   => null,
            ];
            if($this->userModel->register($userData)) {
                $newAdmin = $this->userModel->getUserByEmail($email);
                $this->userModel->setRole($newAdmin->id, 'admin');

                // Auto-grant modules based on the tier of the assigned role
                if(!empty($modules)) {
                    $this->adminModuleModel->setUserPermissions($newAdmin->id, $modules);
                } elseif($roleRow) {
                    // Default grants by tier
                    if($roleRow->tier <= 2) {
                        $this->adminModuleModel->grantModulesByKeys($newAdmin->id,
                            ['dashboard','events','registrations','payments','team_management','tasks','accounts']);
                    } elseif($roleRow->tier == 3) {
                        $this->adminModuleModel->grantModulesByKeys($newAdmin->id,
                            ['dashboard','team_management','tasks']);
                    } elseif($roleRow->tier == 4) {
                        $this->adminModuleModel->grantModulesByKeys($newAdmin->id,
                            ['dashboard','events','registrations','accounts','tasks']);
                    } else {
                        $this->adminModuleModel->grantModulesByKeys($newAdmin->id,
                            ['dashboard','tasks']);
                    }
                }

                // Link the user to the team_members table with chosen role
                if($roleId) {
                    $teamModel->addMember([
                        'user_id'       => $newAdmin->id,
                        'role_id'       => $roleId,
                        'department_id' => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
                        'reports_to'    => null,
                        'name'          => $name,
                        'email'         => $email,
                        'phone'         => '',
                        'joined_at'     => date('Y-m-d'),
                    ]);
                }

                flash('admin_success', $name . ' added as admin successfully.');
            } else {
                flash('admin_error', 'Failed to create admin account.', 'alert alert-danger');
            }
        } else {
            flash('admin_error', 'Email already registered.', 'alert alert-danger');
        }
        redirect('admin/manage_admins');
    }

    public function update_admin_modules($adminId) {
        $this->requireModule('team_management');
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Gate: can only update admins whose tier > myTier
            $targetTier = $this->userModel->getUserTier($adminId);
            if(!canManageTier($targetTier)) {
                flash('admin_error', 'Permission denied — cannot modify an equal or higher authority.', 'alert alert-danger');
                redirect('admin/manage_admins');
                return;
            }
            $modules = isset($_POST['modules']) ? $_POST['modules'] : [];
            $this->adminModuleModel->setUserPermissions($adminId, $modules);
            flash('admin_success', 'Admin permissions updated.');
        }
        redirect('admin/manage_admins');
    }

    public function delete_admin($id) {
        $this->requireModule('team_management');
        $targetTier = $this->userModel->getUserTier($id);
        if(!canManageTier($targetTier)) {
            flash('admin_error', 'Cannot remove an admin at your level or above.', 'alert alert-danger');
            redirect('admin/manage_admins');
            return;
        }
        $this->userModel->deleteUser($id);
        flash('admin_success', 'Admin removed.', 'alert alert-warning');
        redirect('admin/manage_admins');
    }

    // ─── Accounts Module ─────────────────────────────────────────────────

    public function accounts() {
        $this->requireModule('accounts');
        $accountModel = $this->model('Account');

        // Determine which departments this user can see
        if(isSuperAdmin()) {
            $departments = $accountModel->getAllDepartments();
        } else {
            $departments = $accountModel->getDepartmentsForUser($_SESSION['user_id']);
        }

        // Active department (from GET param or first in list)
        $activeDeptId = isset($_GET['dept']) ? (int)$_GET['dept'] : ($departments[0]->id ?? 0);

        // Super admin can see any dept; regular admin must own it
        if(!isSuperAdmin()) {
            $ownedIds = array_map(fn($d) => $d->id, $departments);
            if($activeDeptId > 0 && !in_array($activeDeptId, $ownedIds)) {
                $activeDeptId = $ownedIds[0] ?? 0;
            }
        }

        $entries = $activeDeptId ? $accountModel->getEntriesForDepartment($activeDeptId) : [];
        $summary = $activeDeptId ? $accountModel->getSummaryForDepartment($activeDeptId) : null;
        $activeDept = $activeDeptId ? $accountModel->getDepartmentById($activeDeptId) : null;
        
        $totalSponsorship = $this->sponsorModel->getTotalSponsorship();

        $data = [
            'departments'     => $departments,
            'entries'         => $entries,
            'summary'         => $summary,
            'active_dept'     => $activeDept,
            'active_dept_id'  => $activeDeptId,
            'sidebar_modules' => $this->getSidebarModules(),
            'active_page'     => 'accounts',
            'sponsors_total'  => $totalSponsorship
        ];
        $this->view('admin/accounts', $data);
    }

    public function add_account_entry() {
        $this->requireModule('accounts');
        if($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('admin/accounts'); }

        $accountModel = $this->model('Account');
        $deptId  = (int)$_POST['department_id'];

        // Ownership check for non-super admins
        if(!isSuperAdmin()) {
            $ownedIds = $accountModel->getAdminDepartmentIds($_SESSION['user_id']);
            if(!in_array($deptId, $ownedIds)) { redirect('admin/accounts'); }
        }

        // Handle receipt upload
        $receiptPath = null;
        if(isset($_FILES['receipt']) && $_FILES['receipt']['error'] === 0) {
            $file    = $_FILES['receipt'];
            $ext     = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fname   = 'RCP_' . time() . '_' . $deptId . '.' . $ext;
            $dir     = APPROOT . '/../public/img/receipts/';
            if(!is_dir($dir)) { mkdir($dir, 0777, true); }
            if(move_uploaded_file($file['tmp_name'], $dir . $fname)) {
                $receiptPath = $fname;
            }
        }

        $entry = [
            'department_id' => $deptId,
            'added_by'      => $_SESSION['user_id'],
            'type'          => $_POST['type'],
            'amount'        => (float)$_POST['amount'],
            'description'   => trim(htmlspecialchars($_POST['description'])),
            'receipt_path'  => $receiptPath,
            'entry_date'    => $_POST['entry_date'],
        ];

        if($accountModel->addEntry($entry)) {
            flash('account_success', 'Entry added successfully.');
        } else {
            flash('account_error', 'Failed to add entry.', 'alert alert-danger');
        }
        redirect('admin/accounts?dept=' . $deptId);
    }

    public function account_departments() {
        if(!isSuperAdmin()) { redirect('admin/index'); }
        $accountModel = $this->model('Account');

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim(htmlspecialchars($_POST['name']));
            $desc = trim(htmlspecialchars($_POST['description'] ?? ''));
            if(!empty($name)) {
                $accountModel->addDepartment($name, $desc);
                flash('account_success', 'Department added.');
            }
            redirect('admin/account_departments');
        }

        $admins = $this->userModel->getAdmins();
        $depts  = $accountModel->getAllDepartments();

        $data = [
            'departments'    => $depts,
            'admins'         => $admins,
            'account_model'  => $accountModel,
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'accounts',
        ];
        $this->view('admin/account_departments', $data);
    }

    public function assign_dept_admin($deptId) {
        if(!isSuperAdmin()) { redirect('admin/index'); }
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accountModel = $this->model('Account');
            $userId  = (int)$_POST['user_id'];
            $current = $accountModel->getAdminDepartmentIds($userId);
            if(!in_array($deptId, $current)) {
                $current[] = $deptId;
            }
            $accountModel->setAdminDepartments($userId, $current);
            flash('account_success', 'Admin assigned to department.');
        }
        redirect('admin/account_departments');
    }

    // ─── Team Management Module ───────────────────────────────────────────

    public function team_management() {
        $this->requireModule('team_management');
        $teamModel = $this->model('TeamMember');
        $myTier    = getAdminTier();
        $data = [
            'all_members'    => $teamModel->getAllMembers(),
            // Only show roles the current user can assign (tier > myTier)
            'roles'          => $teamModel->getRolesAboveTier($myTier),
            'all_roles'      => $teamModel->getAllRoles(),   // needed to display existing member roles
            'departments'    => $this->model('Account')->getAllDepartments(),
            'tier_counts'    => $teamModel->countByTier(),
            'current_tier'   => $myTier,
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'team_management',
        ];
        $this->view('admin/team_management', $data);
    }

    public function add_team_member() {
        $this->requireModule('team_management');
        if($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('admin/team_management'); }

        $teamModel = $this->model('TeamMember');
        $myTier    = getAdminTier();

        // Gate: the selected role's tier must be strictly greater than myTier
        $roleId  = (int)$_POST['role_id'];
        $roleRow = $teamModel->getRoleById($roleId);
        if(!$roleRow || !canManageTier($roleRow->tier)) {
            flash('team_error', 'You can only add members with a role at or below your own authority level.', 'alert alert-danger');
            redirect('admin/team_management');
            return;
        }

        $data = [
            'user_id'       => !empty($_POST['user_id'])       ? (int)$_POST['user_id'] : null,
            'role_id'       => $roleId,
            'department_id' => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
            'reports_to'    => !empty($_POST['reports_to'])    ? (int)$_POST['reports_to'] : null,
            'name'          => trim(htmlspecialchars($_POST['name'])),
            'email'         => trim(htmlspecialchars($_POST['email'] ?? '')),
            'phone'         => trim(htmlspecialchars($_POST['phone'] ?? '')),
            'joined_at'     => !empty($_POST['joined_at']) ? $_POST['joined_at'] : null,
        ];

        if($teamModel->addMember($data)) {
            flash('team_success', htmlspecialchars($data['name']) . ' added to the team.');
        } else {
            flash('team_error', 'Failed to add member.', 'alert alert-danger');
        }
        redirect('admin/team_management');
    }

    public function edit_team_member($id) {
        $this->requireModule('team_management');
        if($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('admin/team_management'); }

        $teamModel  = $this->model('TeamMember');
        $existing   = $teamModel->getMemberById($id);

        // Gate: cannot edit someone at your own tier or above
        if(!$existing || !canManageTier($existing->tier)) {
            flash('team_error', 'You cannot edit a member at your level or above.', 'alert alert-danger');
            redirect('admin/team_management');
            return;
        }

        // Gate: cannot promote someone to a tier <= myTier
        $newRoleRow = $teamModel->getRoleById((int)$_POST['role_id']);
        if(!$newRoleRow || !canManageTier($newRoleRow->tier)) {
            flash('team_error', 'Cannot assign a role at your level or above.', 'alert alert-danger');
            redirect('admin/team_management');
            return;
        }

        $data = [
            'id'            => $id,
            'role_id'       => (int)$_POST['role_id'],
            'department_id' => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
            'reports_to'    => !empty($_POST['reports_to'])    ? (int)$_POST['reports_to'] : null,
            'name'          => trim(htmlspecialchars($_POST['name'])),
            'email'         => trim(htmlspecialchars($_POST['email'] ?? '')),
            'phone'         => trim(htmlspecialchars($_POST['phone'] ?? '')),
            'is_active'     => isset($_POST['is_active']) ? 1 : 0,
        ];

        if($teamModel->updateMember($data)) {
            flash('team_success', 'Member updated.');
        } else {
            flash('team_error', 'Update failed.', 'alert alert-danger');
        }
        redirect('admin/team_management');
    }

    public function delete_team_member($id) {
        $this->requireModule('team_management');
        $teamModel = $this->model('TeamMember');
        $member    = $teamModel->getMemberById($id);

        // Gate: can only delete members with tier strictly > myTier
        if(!$member || !canManageTier($member->tier)) {
            flash('team_error', 'You can only remove members with a lower authority than yours.', 'alert alert-danger');
            redirect('admin/team_management');
            return;
        }

        $teamModel->deleteMember($id);
        flash('team_success', htmlspecialchars($member->name) . ' removed from the team.', 'alert alert-warning');
        redirect('admin/team_management');
    }

    // ─── Tasks Module ─────────────────────────────────────────────────────

    public function tasks() {
        $this->requireModule('tasks');
        $taskModel = $this->model('Task');
        $teamModel = $this->model('TeamMember');

        $status   = isset($_GET['status'])   ? trim($_GET['status'])   : '';
        $priority = isset($_GET['priority']) ? trim($_GET['priority']) : '';
        $assignee = isset($_GET['assignee']) ? (int)$_GET['assignee'] : 0;

        $data = [
            'tasks'          => $taskModel->getFilteredTasks($status, $priority, $assignee),
            'task_counts'    => $taskModel->countByStatus(),
            'all_members'    => $teamModel->getAllMembers(),
            'status_filter'  => $status,
            'priority_filter'=> $priority,
            'assignee_filter'=> $assignee,
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'tasks',
        ];
        $this->view('admin/tasks', $data);
    }

    public function add_task() {
        $this->requireModule('tasks');
        if($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('admin/tasks'); }

        $teamModel  = $this->model('TeamMember');
        $assigneeId = (int)$_POST['assigned_to'];
        $assignee   = $teamModel->getMemberById($assigneeId);

        if(!$assignee || $assignee->tier < getAdminTier()) {
            flash('task_error', 'You cannot assign a task to someone with higher authority.', 'alert alert-danger');
            redirect('admin/tasks');
            return;
        }

        $taskModel = $this->model('Task');
        $data = [
            'title'       => trim(htmlspecialchars($_POST['title'])),
            'description' => trim(htmlspecialchars($_POST['description'] ?? '')),
            'assigned_to' => $assigneeId,
            'assigned_by' => $_SESSION['user_id'],
            'priority'    => $_POST['priority'],
            'status'      => 'pending',
            'due_date'    => !empty($_POST['due_date']) ? $_POST['due_date'] : null,
        ];

        if($taskModel->addTask($data)) {
            flash('task_success', 'Task created and assigned.');
        } else {
            flash('task_error', 'Failed to create task.', 'alert alert-danger');
        }
        redirect('admin/tasks');
    }

    public function task_detail($id) {
        $this->requireModule('tasks');
        $taskModel = $this->model('Task');
        $task      = $taskModel->getTaskById($id);
        if(!$task) { die('Task not found.'); }

        $data = [
            'task'           => $task,
            'followups'      => $taskModel->getFollowups($id),
            'sidebar_modules'=> $this->getSidebarModules(),
            'active_page'    => 'tasks',
        ];
        $this->view('admin/task_detail', $data);
    }

    public function add_followup($taskId) {
        $this->requireModule('tasks');
        if($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('admin/task_detail/' . $taskId); }

        $taskModel    = $this->model('Task');
        $note         = trim(htmlspecialchars($_POST['note']));
        $statusChange = !empty($_POST['new_status']) ? $_POST['new_status'] : null;

        if(!empty($note)) {
            $taskModel->addFollowup($taskId, $_SESSION['user_id'], $note, $statusChange);
            if($statusChange) {
                $taskModel->updateStatus($taskId, $statusChange);
            }
            flash('task_success', 'Followup added.');
        }
        redirect('admin/task_detail/' . $taskId);
    }

    public function delete_task($id) {
        $this->requireModule('tasks');
        if(!isSuperAdmin()) { redirect('admin/tasks'); }
        $this->model('Task')->deleteTask($id);
        flash('task_success', 'Task deleted.', 'alert alert-warning');
        redirect('admin/tasks');
    }

    private function db_dummy() {} // placeholder to avoid syntax error    // ─── Documents ───────────────────────────────────────────────────────
    public function documents() {
        $this->requireModule('documents');
        $folderId = isset($_GET['folder']) ? (int)$_GET['folder'] : null;

        $folders = $this->documentModel->getFolders($folderId);
        $docs    = $this->documentModel->getDocuments($folderId);
        $breadcrumbs = $folderId ? $this->documentModel->getFolderBreadcrumbs($folderId) : [];
        $currentFolder = $folderId ? $this->documentModel->getFolderById($folderId) : null;
        
        $data = [
            'sidebar_modules' => $this->getSidebarModules(),
            'active_page'     => 'documents',
            'folders'         => $folders,
            'documents'       => $docs,
            'breadcrumbs'     => $breadcrumbs,
            'current_folder'  => $currentFolder,
            'user_tier'       => $this->userModel->getUserTier($_SESSION['user_id'])
        ];

        // Initialize unlocked docs array in session if not set
        if (!isset($_SESSION['unlocked_docs'])) {
            $_SESSION['unlocked_docs'] = [];
        }

        $this->view('admin/documents', $data);
    }

    public function add_folder() {
        $this->requireModule('documents');
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name'       => trim($_POST['name']),
                'parent_id'  => !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null,
                'created_by' => $_SESSION['user_id']
            ];
            if($this->documentModel->addFolder($data)) {
                flash('doc_success', 'Folder created successfully.');
            } else {
                flash('doc_error', 'Something went wrong while creating the folder.');
            }
            $redirectUrl = 'admin/documents' . ($data['parent_id'] ? '?folder=' . $data['parent_id'] : '');
            redirect($redirectUrl);
        }
    }

    public function delete_folder($id) {
        $this->requireModule('documents');
        $folder = $this->documentModel->getFolderById($id);
        if($folder) {
            $tier = $this->userModel->getUserTier($_SESSION['user_id']);
            if ($folder->created_by == $_SESSION['user_id'] || isSuperAdmin() || $tier <= 2) {
                if($this->documentModel->deleteFolder($id)) {
                    flash('doc_success', 'Folder deleted securely.');
                }
            } else {
                flash('doc_error', 'Unauthorized to delete this folder.');
            }
            $redirectUrl = 'admin/documents' . ($folder->parent_id ? '?folder=' . $folder->parent_id : '');
            redirect($redirectUrl);
        }
    }

    public function add_document() {
        $this->requireModule('documents');
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'folder_id'   => !empty($_POST['folder_id']) ? (int)$_POST['folder_id'] : null,
                'title'       => trim($_POST['title']),
                'url'         => trim($_POST['url']),
                'password'    => !empty($_POST['password']) ? trim($_POST['password']) : null,
                'tag'         => !empty($_POST['tag']) ? trim($_POST['tag']) : null,
                'uploaded_by' => $_SESSION['user_id']
            ];

            if($this->documentModel->addDocument($data)) {
                flash('doc_success', 'Document link deployed securely to vault.');
            } else {
                flash('doc_error', 'Something went wrong while deploying the document.');
            }
            $redirectUrl = 'admin/documents' . ($data['folder_id'] ? '?folder=' . $data['folder_id'] : '');
            redirect($redirectUrl);
        }
    }

    public function toggle_document_pin($id) {
        $this->requireModule('documents');
        $doc = $this->documentModel->getDocumentById($id);
        if($doc) {
            $tier = $this->userModel->getUserTier($_SESSION['user_id']);
            if (isSuperAdmin() || $tier <= 2) {
                $this->documentModel->togglePin($id);
            }
            $redirectUrl = 'admin/documents' . ($doc->folder_id ? '?folder=' . $doc->folder_id : '');
            redirect($redirectUrl);
        }
    }

    public function unlock_document($id) {
        $this->requireModule('documents');
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $doc = $this->documentModel->getDocumentById($id);
            if(!$doc) {
                redirect('admin/documents');
            }

            $userTier = $this->userModel->getUserTier($_SESSION['user_id']);
            $providedPass = trim($_POST['password'] ?? '');

            // Super Admin (1) or Event Coordinator (2) bypass OR password match
            if (isSuperAdmin() || $userTier <= 2 || empty($doc->password) || $doc->password === $providedPass) {
                $_SESSION['unlocked_docs'][] = $doc->id;
                flash('doc_success', 'Document unlocked successfully.');
            } else {
                flash('doc_error', 'Incorrect password!');
            }
            redirect('admin/documents');
        }
    }

    public function delete_document($id) {
        $this->requireModule('documents');
        $doc = $this->documentModel->getDocumentById($id);
        if($doc) {
            // Only uploader, Super Admins, or core admins can delete
            $tier = $this->userModel->getUserTier($_SESSION['user_id']);
            if ($doc->uploaded_by == $_SESSION['user_id'] || isSuperAdmin() || $tier <= 2) {
                if($this->documentModel->deleteDocument($id)) {
                    flash('doc_success', 'Document deleted successfully.');
                }
            } else {
                flash('doc_error', 'Unauthorized to delete this document.');
            }
            $redirectUrl = 'admin/documents' . ($doc->folder_id ? '?folder=' . $doc->folder_id : '');
            redirect($redirectUrl);
        }
    }
    // ─── Sponsors ────────────────────────────────────────────────────────
    public function sponsors() {
        $this->requireModule('sponsors');
        $sponsors = $this->sponsorModel->getSponsors();
        $total    = $this->sponsorModel->getTotalSponsorship();

        $data = [
            'sidebar_modules' => $this->getSidebarModules(),
            'active_page'     => 'sponsors',
            'sponsors'        => $sponsors,
            'total_amount'    => $total,
            'user_tier'       => $this->userModel->getUserTier($_SESSION['user_id'])
        ];
        
        $this->view('admin/sponsors', $data);
    }

    public function add_sponsor() {
        $this->requireModule('sponsors');
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name'        => trim($_POST['name']),
                'tier'        => trim($_POST['tier']),
                'amount'      => trim($_POST['amount']),
                'website_url' => trim($_POST['website_url'] ?? ''),
                'logo_url'    => trim($_POST['logo_url'] ?? '')
            ];
            
            if($this->sponsorModel->addSponsor($data)) {
                flash('sponsor_success', 'Sponsor successfully added!');
            } else {
                flash('sponsor_error', 'Failed to add sponsor');
            }
            redirect('admin/sponsors');
        }
    }

    public function edit_sponsor($id) {
        $this->requireModule('sponsors');
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id'          => $id,
                'name'        => trim($_POST['name']),
                'tier'        => trim($_POST['tier']),
                'amount'      => trim($_POST['amount']),
                'website_url' => trim($_POST['website_url'] ?? ''),
                'logo_url'    => trim($_POST['logo_url'] ?? '')
            ];
            
            if($this->sponsorModel->updateSponsor($data)) {
                flash('sponsor_success', 'Sponsor details updated!');
            } else {
                flash('sponsor_error', 'Something went wrong while updating.');
            }
            redirect('admin/sponsors');
        }
    }
    
    public function delete_sponsor($id) {
        $this->requireModule('sponsors');
        if($this->sponsorModel->deleteSponsor($id)) {
            flash('sponsor_success', 'Sponsor has been removed.');
        } else {
            flash('sponsor_error', 'Unable to execute deletion command.');
        }
        redirect('admin/sponsors');
    }

}
