<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($data['title']) ? $data['title'] . ' | ' : ''; ?><?php echo SITENAME; ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/public/css/style.css">
</head>
<body>
    <!-- Ambient glowing backgrounds for all pages -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top glass-navbar py-3">
        <div class="container">
            <a class="navbar-brand text-gradient fw-bold fs-3" href="<?php echo URLROOT; ?>">AVISHKAR '26</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo URLROOT; ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URLROOT; ?>/pages/workshops">Workshops</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URLROOT; ?>/pages/competitions">Competitions</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URLROOT; ?>/pages/schedule">Schedule</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URLROOT; ?>/pages/team">Team</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URLROOT; ?>/pages/sponsors">Sponsors</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URLROOT; ?>/pages/contact">Contact</a></li>
                </ul>
                <ul class="navbar-nav ms-4 align-items-center">
                    <?php if(isLoggedIn()) : ?>
                        <?php if(isAdmin()) : ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-light me-3 rounded-pill px-4" href="<?php echo URLROOT; ?>/admin/index">
                                <i class="fas fa-shield-alt me-2"></i>Admin
                            </a>
                        </li>
                        <?php else : ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-light me-3 rounded-pill px-4" href="<?php echo URLROOT; ?>/dashboard/index">
                                <i class="fas fa-user me-2"></i>Dashboard
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="btn btn-primary rounded-pill px-4 btn-glow" href="<?php echo URLROOT; ?>/users/logout">Logout</a>
                        </li>
                    <?php else : ?>
                        <li class="nav-item">
                            <a class="nav-link me-3 fw-bold" href="<?php echo URLROOT; ?>/users/login">Log In</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg text-white glowing-border" href="<?php echo URLROOT; ?>/users/register">Register Now</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="main-content">
