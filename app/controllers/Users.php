<?php
class Users extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function register() {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data =[
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'name_err' => '',
                'email_err' => '',
                'phone_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            // Validate Email
            if(empty($data['email'])){
                $data['email_err'] = 'Please enter email';
            } else {
                if($this->userModel->findUserByEmail($data['email'])){
                    $data['email_err'] = 'Email is already taken';
                }
            }

            // Validate Name
            if(empty($data['name'])){
                $data['name_err'] = 'Please enter name';
            }

            // Validate Password
            if(empty($data['password'])){
                $data['password_err'] = 'Please enter password';
            } elseif(strlen($data['password']) < 6){
                $data['password_err'] = 'Password must be at least 6 characters';
            }

            // Validate Confirm Password
            if(empty($data['confirm_password'])){
                $data['confirm_password_err'] = 'Please confirm password';
            } else {
                if($data['password'] != $data['confirm_password']){
                    $data['confirm_password_err'] = 'Passwords do not match';
                }
            }

            // Make sure errors are empty
            if(empty($data['email_err']) && empty($data['name_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])){
                // Hash Password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                // Register User
                if($this->userModel->register($data)){
                    flash('register_success', 'You are registered and can log in');
                    redirect('users/login');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('auth/register', $data);
            }

        } else {
            // Init data
            $data =[
                'name' => '',
                'email' => '',
                'phone' => '',
                'password' => '',
                'confirm_password' => '',
                'name_err' => '',
                'email_err' => '',
                'phone_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            // Load view
            $this->view('auth/register', $data);
        }
    }

    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data =[
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => '',
            ];

            if(empty($data['email'])){
                $data['email_err'] = 'Please enter email';
            }

            if(empty($data['password'])){
                $data['password_err'] = 'Please enter password';
            }

            if($this->userModel->findUserByEmail($data['email'])){
                // User found
            } else {
                $data['email_err'] = 'No user found';
            }

            if(empty($data['email_err']) && empty($data['password_err'])){
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);

                if($loggedInUser){
                    // Create Session
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['password_err'] = 'Password incorrect';
                    $this->view('auth/login', $data);
                }
            } else {
                $this->view('auth/login', $data);
            }

        } else {
            $data =[
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => '',
            ];
            $this->view('auth/login', $data);
        }
    }

    public function googleLogin() {
        $google_client_id = GOOGLE_CLIENT_ID;
        $redirect_uri = URLROOT . '/users/googleCallback';
        $scope = 'email profile';
        
        $url = 'https://accounts.google.com/o/oauth2/v2/auth?response_type=code' .
               '&client_id=' . $google_client_id .
               '&redirect_uri=' . urlencode($redirect_uri) .
               '&scope=' . urlencode($scope);
               
        header('Location: ' . $url);
        exit;
    }

    public function googleCallback() {
        if(!isset($_GET['code'])) {
            redirect('users/login');
            return;
        }

        $code = $_GET['code'];
        $redirect_uri = URLROOT . '/users/googleCallback';

        // Exchange code for token
        $token_url = 'https://oauth2.googleapis.com/token';
        $post_data = [
            'code' => $code,
            'client_id' => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri' => $redirect_uri,
            'grant_type' => 'authorization_code'
        ];

        $ch = curl_init($token_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
        $response = curl_exec($ch);
        curl_close($ch);

        $token_data = json_decode($response, true);

        if(isset($token_data['access_token'])) {
            // Get user info
            $info_url = 'https://www.googleapis.com/oauth2/v2/userinfo';
            $ch = curl_init($info_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token_data['access_token']]);
            $info_response = curl_exec($ch);
            curl_close($ch);

            $user_info = json_decode($info_response, true);

            if(isset($user_info['email'])) {
                $email = $user_info['email'];
                $name = $user_info['name'] ?? 'Google User';

                $loggedInUser = $this->userModel->getUserByEmail($email);

                if($loggedInUser) {
                    // Optionally update the picture if missing
                    if(empty($loggedInUser->profile_pic) && isset($user_info['picture'])) {
                        $this->userModel->updateProfilePic($loggedInUser->id, $user_info['picture']);
                        $loggedInUser->profile_pic = $user_info['picture'];
                    }
                    $this->createUserSession($loggedInUser);
                } else {
                    // Register the user automatically
                    $data = [
                        'name' => $name,
                        'email' => $email,
                        'phone' => '',
                        'password' => password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT),
                        'auth_provider' => 'google',
                        'profile_pic' => $user_info['picture'] ?? null
                    ];

                    if($this->userModel->register($data)) {
                        $newUser = $this->userModel->getUserByEmail($email);
                        $this->createUserSession($newUser);
                    } else {
                        die('Failed to register via Google');
                    }
                }
            } else {
                die('Failed to get email from Google');
            }
        } else {
            die('Google login failed');
        }
    }

    public function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_name'] = $user->name;
        $_SESSION['user_role'] = $user->role;

        if($user->role == 'admin' || $user->role == 'super_admin') {
            redirect('admin/index');
        } else {
            redirect('dashboard/index');
        }
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role']);
        session_destroy();
        redirect('users/login');
    }
}
