<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center justify-content-center text-center position-relative" style="min-height: 90vh; overflow: hidden;">
    <div class="container hero-content position-relative" style="z-index: 2;">
        
        <div class="mb-4">
            <span class="badge rounded-pill bg-dark border border-secondary px-3 py-2 text-white-50 animate-up">
                <i class="fas fa-satellite-dish text-primary me-2"></i> National Level Tech Symposium
            </span>
        </div>

        <h1 class="display-1 fw-bold mb-3 animate-up delay-1 letter-spacing-1">
            <span class="text-white">Experience</span><br>
            <span class="text-gradient">AVISHKAR '26</span>
        </h1>
        
        <p class="lead mb-5 mx-auto animate-up delay-2 text-gray fs-4" style="max-width: 700px; font-weight: 300;">
            Innovate, Create & Elevate. Join the biggest gathering of technical minds pushing the boundaries of technology.
        </p>
        
        <div class="animate-up delay-3 d-flex flex-column flex-sm-row justify-content-center gap-3 mb-5">
            <a href="<?php echo URLROOT; ?>/pages/workshops" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fs-5 btn-glow shadow-lg">
                Explore Events <i class="fas fa-arrow-right ms-2"></i>
            </a>
            <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-outline-light btn-lg rounded-pill px-5 py-3 fs-5 shadow-sm">
                Register Now
            </a>
        </div>
        
        <!-- Premium Glassmorphism Countdown -->
        <div class="countdown mx-auto p-4 rounded-4 animate-up delay-3 mb-3 d-inline-block" id="countdown" style="background: var(--card-bg); border: 1px solid var(--card-border); backdrop-filter: blur(20px);">
            <div class="d-flex justify-content-center gap-3 gap-md-5">
                <div class="text-center px-2 px-md-3">
                    <span id="days" class="display-3 fw-bold text-gradient-2">00</span>
                    <p class="text-uppercase small text-gray fw-bold mt-2 mb-0 letter-spacing-1">Days</p>
                </div>
                <div class="text-center px-2 px-md-3 border-start border-secondary">
                    <span id="hours" class="display-3 fw-bold text-gradient-2">00</span>
                    <p class="text-uppercase small text-gray fw-bold mt-2 mb-0 letter-spacing-1">Hours</p>
                </div>
                <div class="text-center px-2 px-md-3 border-start border-secondary">
                    <span id="mins" class="display-3 fw-bold text-gradient-2">00</span>
                    <p class="text-uppercase small text-gray fw-bold mt-2 mb-0 letter-spacing-1">Mins</p>
                </div>
                <div class="text-center px-2 px-md-3 border-start border-secondary d-none d-sm-block">
                    <span id="secs" class="display-3 fw-bold text-gradient-2">00</span>
                    <p class="text-uppercase small text-gray fw-bold mt-2 mb-0 letter-spacing-1">Secs</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5 position-relative" style="background: rgba(0,0,0,0.3); border-top: 1px solid var(--card-border); border-bottom: 1px solid var(--card-border);">
    <div class="container py-4">
        <div class="row text-center g-4 justify-content-center">
            <div class="col-6 col-md-3 hover-glow">
                <h2 class="display-3 fw-bold text-white mb-0"><?php echo !empty($data['total_events']) ? $data['total_events'] : '0'; ?></h2>
                <p class="text-uppercase text-primary fw-bold letter-spacing-1 mt-2">Core Events</p>
            </div>
            <div class="col-6 col-md-3 hover-glow">
                <h2 class="display-3 fw-bold text-white mb-0"><?php echo !empty($data['total_workshops']) ? $data['total_workshops'] : '0'; ?></h2>
                <p class="text-uppercase text-primary fw-bold letter-spacing-1 mt-2">Workshops</p>
            </div>
            <div class="col-6 col-md-3 hover-glow">
                <h2 class="display-3 fw-bold text-white mb-0"><?php echo !empty($data['total_participants']) ? $data['total_participants'] : '10K+'; ?></h2>
                <p class="text-uppercase text-primary fw-bold letter-spacing-1 mt-2">Participants</p>
            </div>
            <div class="col-6 col-md-3 hover-glow">
                <h2 class="display-3 fw-bold text-white mb-0">3</h2>
                <p class="text-uppercase text-primary fw-bold letter-spacing-1 mt-2">Days of Tech</p>
            </div>
        </div>
    </div>
</section>

<!-- Highlights Section -->
<section class="highlights-section py-5 position-relative z-1">
    <div class="container py-5 my-5">
        <div class="text-center mb-5 pb-3">
            <span class="text-primary fw-bold text-uppercase letter-spacing-1 small">Discover</span>
            <h2 class="display-4 fw-bold text-white mt-2 mb-3">Event <span class="text-gradient">Highlights</span></h2>
            <p class="text-gray mx-auto" style="max-width: 600px;">Explore the major attractions of Avishkar '26. From coding battles to robotics arenas, we have something for every tech enthusiast.</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 hover-card p-4 border-0">
                    <div class="card-body">
                        <div class="icon-box rounded-3 d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px; background: rgba(0, 229, 255, 0.1); border: 1px solid rgba(0, 229, 255, 0.3);">
                            <i class="fas fa-robot fs-3" style="color: var(--primary-color);"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-3">Robotics Excellence</h4>
                        <p class="text-gray mb-4">Build and program your own robots from scratch with industry experts. Complete obstacle courses and combat arenas.</p>
                        <a href="<?php echo URLROOT; ?>/pages/workshops" class="text-decoration-none fw-bold text-primary hover-white">Learn More <i class="fas fa-arrow-right ms-1 fs-6"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 hover-card p-4 border-0">
                    <div class="card-body">
                        <div class="icon-box rounded-3 d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px; background: rgba(176, 39, 255, 0.1); border: 1px solid rgba(176, 39, 255, 0.3);">
                            <i class="fas fa-code fs-3" style="color: var(--secondary-color);"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-3">24-Hour Hackathon</h4>
                        <p class="text-gray mb-4">Code non-stop, solve real-world problems and win massive cash prizes in our flagship software development competition.</p>
                        <a href="<?php echo URLROOT; ?>/pages/competitions" class="text-decoration-none fw-bold" style="color: var(--secondary-color);">Learn More <i class="fas fa-arrow-right ms-1 fs-6"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 hover-card p-4 border-0">
                    <div class="card-body">
                        <div class="icon-box rounded-3 d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px; background: rgba(255, 42, 95, 0.1); border: 1px solid rgba(255, 42, 95, 0.3);">
                            <i class="fas fa-gamepad fs-3" style="color: var(--accent-color);"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-3">E-Sports Arena</h4>
                        <p class="text-gray mb-4">Compete against the best regional teams in popular game titles like Valorant and BGMI. Huge prize pools await the champions.</p>
                        <a href="<?php echo URLROOT; ?>/pages/competitions" class="text-decoration-none fw-bold" style="color: var(--accent-color);">Learn More <i class="fas fa-arrow-right ms-1 fs-6"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section py-5 my-5 position-relative">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card p-5 text-center text-white border-0 overflow-hidden shadow-lg hover-card" style="background: var(--gradient-1);">
                    <!-- Decorative back elements inside card -->
                    <div class="position-absolute" style="top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; filter: blur(30px);"></div>
                    
                    <div class="position-relative z-1">
                        <h2 class="display-5 fw-bold mb-4">Ready to showcase your skills?</h2>
                        <p class="lead mb-5 mx-auto" style="max-width: 600px;">Don't miss the opportunity to network with industry leaders, win exciting prizes, and be part of an amazing community.</p>
                        <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-light btn-lg rounded-pill px-5 py-3 fs-5 fw-bold text-dark shadow-lg">
                            Get Your Pass Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Simple Countdown Script for 9th April 2026
    const targetDate = new Date("Apr 09, 2026 09:00:00").getTime();
    
    const countdownInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = targetDate - now;
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById("days").innerHTML = days < 10 ? '0' + days : days;
        document.getElementById("hours").innerHTML = hours < 10 ? '0' + hours : hours;
        document.getElementById("mins").innerHTML = minutes < 10 ? '0' + minutes : minutes;
        
        // Sometimes seconds container is hidden on small screens
        let secElem = document.getElementById("secs");
        if(secElem) secElem.innerHTML = seconds < 10 ? '0' + seconds : seconds;
        
        if (distance < 0) {
            clearInterval(countdownInterval);
            document.getElementById("countdown").innerHTML = "<h2 class='text-primary fw-bold text-center w-100 m-0'>EVENT HAS STARTED!</h2>";
        }
    }, 1000);
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
