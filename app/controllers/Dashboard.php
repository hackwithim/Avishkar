<?php
class Dashboard extends Controller {
    private $registrationModel;
    private $eventModel;
    private $paymentModel;

    public function __construct() {
        if(!isLoggedIn()){
            redirect('users/login');
        }

        $this->registrationModel = $this->model('Registration');
        $this->eventModel = $this->model('Event');
        $this->paymentModel = $this->model('Payment');
    }

    public function updateProfile() {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $userModel = $this->model('User');
            
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'id' => $_SESSION['user_id'],
                'name' => trim($_POST['name']),
                'phone' => trim($_POST['phone'])
            ];
            
            if($userModel->updateProfile($data)){
                // Handle Profile Pic Upload
                if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
                    $file = $_FILES['profile_pic'];
                    $fileName = time() . '_' . basename($file['name']);
                    $targetDir = APPROOT . '/../public/img/profiles/';
                    
                    if(!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    
                    $targetFile = $targetDir . $fileName;
                    
                    if(move_uploaded_file($file['tmp_name'], $targetFile)) {
                        $userModel->updateProfilePic($_SESSION['user_id'], $fileName);
                    }
                }

                flash('register_success', 'Profile updated successfully.');
            } else {
                flash('register_error', 'Something went wrong while updating profile.', 'alert alert-danger');
            }
            redirect('dashboard/index');
        } else {
            redirect('dashboard/index');
        }
    }

    public function index() {
        $registrations = $this->registrationModel->getUserRegistrations($_SESSION['user_id']);
        $events = $this->eventModel->getEvents();
        $userModel = $this->model('User');
        $user = $userModel->getUserByEmail($_SESSION['user_email']);
        
        // Extract array of just the event IDs the user has registered for
        $registeredEventIds = [];
        if(!empty($registrations)){
            foreach($registrations as $reg){
                $registeredEventIds[] = $reg->event_id;
            }
        }

        $data = [
            'registrations' => $registrations,
            'events' => $events,
            'user' => $user,
            'registeredEventIds' => $registeredEventIds
        ];

        $this->view('user/dashboard', $data);
    }

    public function register($eventId) {
        $event = $this->eventModel->getEventById($eventId);
        if(!$event) {
            redirect('pages/index');
        }

        // Check if already registered
        if($this->registrationModel->checkUserRegistered($_SESSION['user_id'], $eventId)){
            flash('register_error', 'You are already registered for this event', 'alert alert-danger');
            redirect('dashboard/index');
            return;
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($event->fee > 0) {
                // Mock payment integration
                $paymentId = $this->paymentModel->createPayment($_SESSION['user_id'], $event->fee, 'TXN_'.time(), 'Razorpay', 'success');
                if($paymentId) {
                    $qrcode = md5($_SESSION['user_id'].$eventId.time());
                    if($this->registrationModel->registerUserForEvent($_SESSION['user_id'], $eventId, $paymentId, $qrcode)){
                        flash('payment_success', 'Payment successful and registered for ' . $event->title);
                        redirect('dashboard/index');
                    } else {
                        die('Registration failed');
                    }
                } else {
                    flash('payment_error', 'Payment failed', 'alert alert-danger');
                    redirect('pages/index');
                }
            } else {
                // Free event
                $qrcode = md5($_SESSION['user_id'].$eventId.time());
                if($this->registrationModel->registerUserForEvent($_SESSION['user_id'], $eventId, null, $qrcode)){
                    flash('register_success', 'Registered successfully for ' . $event->title);
                    redirect('dashboard/index');
                } else {
                    die('Registration failed');
                }
            }
        } else {
            $data = [
                'event' => $event
            ];
            $this->view('user/payment', $data);
        }
    }
}
