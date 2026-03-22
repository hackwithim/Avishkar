<?php
class Pages extends Controller {
    private $eventModel;
    private $teamModel;
    private $sponsorModel;
    private $contactModel;
    private $registrationModel;

    public function __construct(){
        $this->eventModel = $this->model('Event');
        $this->teamModel = $this->model('Team');
        $this->sponsorModel = $this->model('Sponsor');
        $this->contactModel = $this->model('Contact');
        $this->registrationModel = $this->model('Registration');
    }

    public function index(){
        $events = $this->eventModel->getEvents();
        $total_events = count($events);
        $total_workshops = count($this->eventModel->getEventsByCategory('workshop'));
        $total_participants = count($this->registrationModel->getAllRegistrations());

        $data = [
            'title' => 'AVISHKAR \'26 Dashboard',
            'events' => $events,
            'total_events' => $total_events,
            'total_workshops' => $total_workshops,
            'total_participants' => $total_participants
        ];

        $this->view('pages/index', $data);
    }

    public function workshops(){
        $workshops = $this->eventModel->getEventsByCategory('workshop');
        $data = [
            'title' => 'Workshops',
            'events' => $workshops
        ];

        $this->view('pages/workshops', $data);
    }

    public function competitions(){
        $competitions = $this->eventModel->getEventsByCategory('competition');
        $data = [
            'title' => 'Competitions',
            'events' => $competitions
        ];

        $this->view('pages/competitions', $data);
    }

    public function schedule(){
        $events = $this->eventModel->getEvents();
        $data = [
            'title' => 'Event Schedule',
            'events' => $events
        ];

        $this->view('pages/schedule', $data);
    }

    public function team(){
        $team = $this->teamModel->getTeamMembers();
        $data = [
            'title' => 'Our Team',
            'team' => $team
        ];

        $this->view('pages/team', $data);
    }

    public function sponsors(){
        $sponsors = $this->sponsorModel->getSponsors();
        $data = [
            'title' => 'Our Sponsors',
            'sponsors' => $sponsors
        ];

        $this->view('pages/sponsors', $data);
    }

    public function contact(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'title' => 'Contact Us',
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'subject' => trim($_POST['subject']),
                'message' => trim($_POST['message']),
                'name_error' => '',
                'email_error' => '',
                'message_error' => ''
            ];

            if(empty($data['name'])){
                $data['name_error'] = 'Please enter name';
            }
            if(empty($data['email'])){
                $data['email_error'] = 'Please enter email';
            }
            if(empty($data['message'])){
                $data['message_error'] = 'Please enter message';
            }

            if(empty($data['name_error']) && empty($data['email_error']) && empty($data['message_error'])){
                if($this->contactModel->submitForm($data)){
                    flash('contact_success', 'Message sent successfully');
                    redirect('pages/contact');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('pages/contact', $data);
            }
        } else {
            $data = [
                'title' => 'Contact Us',
                'name' => '',
                'email' => '',
                'subject' => '',
                'message' => '',
                'name_error' => '',
                'email_error' => '',
                'message_error' => ''
            ];
            $this->view('pages/contact', $data);
        }
    }
}
