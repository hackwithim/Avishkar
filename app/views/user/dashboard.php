<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="container py-5">
    <?php flash('register_error'); ?>
    <?php flash('payment_success'); ?>
    <?php flash('register_success'); ?>
    
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold text-white mb-0">Welcome, <span class="text-gradient"><?php echo $_SESSION['user_name']; ?></span></h1>
            <p class="lead text-white-50 mt-2">Manage your event registrations here.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="<?php echo URLROOT; ?>/pages/workshops" class="btn btn-outline-primary rounded-pill btn-glow me-2">Workshops</a>
            <a href="<?php echo URLROOT; ?>/pages/competitions" class="btn btn-primary rounded-pill btn-glow">Competitions</a>
        </div>
    </div>

    <div class="row gx-4">
        <!-- left column -->
        <div class="col-lg-4 mb-4">
            <!-- Profile Card -->
            <div class="card bg-dark border-secondary hover-card h-100">
                <div class="card-header bg-black border-secondary py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white"><i class="fas fa-user-circle me-2 text-primary"></i>Your Profile</h5>
                    <button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#editProfileModal"><i class="fas fa-edit"></i> Edit</button>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <?php 
                        $avatarPath = URLROOT . '/public/img/default_avatar.png'; 
                        if(!empty($data['user']->profile_pic)) {
                            if(strpos($data['user']->profile_pic, 'http') === 0) {
                                $avatarPath = $data['user']->profile_pic;
                            } else {
                                $avatarPath = URLROOT . '/public/img/profiles/' . $data['user']->profile_pic;
                            }
                        }
                        ?>
                        <img src="<?php echo $avatarPath; ?>" alt="Profile Picture" class="rounded-circle border border-primary border-3 shadow" style="width: 120px; height: 120px; object-fit: cover;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($data['user']->name); ?>&background=0d6efd&color=fff&size=120';">
                    </div>
                    <div class="mb-3">
                        <small class="text-white-50 text-uppercase letter-spacing-1 d-block mb-1">Name</small>
                        <p class="fs-5 text-white mb-0 fw-bold"><?php echo htmlspecialchars($data['user']->name); ?></p>
                    </div>
                    <div class="mb-3">
                        <small class="text-white-50 text-uppercase letter-spacing-1 d-block mb-1">Email</small>
                        <p class="text-white mb-0"><?php echo htmlspecialchars($data['user']->email); ?></p>
                    </div>
                    <div>
                        <small class="text-white-50 text-uppercase letter-spacing-1 d-block mb-1">Phone</small>
                        <p class="text-white mb-0"><?php echo !empty($data['user']->phone) ? htmlspecialchars($data['user']->phone) : 'Not provided'; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- right column -->
        <div class="col-lg-8 mb-4">
            <!-- Available Events -->
            <div class="card bg-dark border-secondary h-100">
                <div class="card-header bg-black border-secondary py-3">
                    <h5 class="mb-0 text-white"><i class="fas fa-calendar-alt me-2 text-primary"></i>Participate in Events</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle">
                            <thead class="text-uppercase small text-white-50">
                                <tr>
                                    <th class="ps-4">Event Name</th>
                                    <th>Category</th>
                                    <th>Date</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $availableEventsFound = false;
                                foreach($data['events'] as $event) : 
                                    if(!in_array($event->id, $data['registeredEventIds'])) :
                                        $availableEventsFound = true;
                                ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-white"><?php echo htmlspecialchars($event->title); ?></td>
                                        <td><span class="badge bg-secondary rounded-pill"><?php echo ucfirst($event->category); ?></span></td>
                                        <td><?php echo date('d M Y', strtotime($event->event_date)); ?></td>
                                        <td class="text-end pe-4">
                                            <a href="<?php echo URLROOT; ?>/dashboard/register/<?php echo $event->id; ?>" class="btn btn-sm btn-primary rounded-pill btn-glow">Participate</a>
                                        </td>
                                    </tr>
                                <?php 
                                    endif;
                                endforeach; 
                                
                                if(!$availableEventsFound):
                                ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-white-50">You have registered for all available events!</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Your Registrations -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-black border-secondary py-3">
                    <h5 class="mb-0 text-white"><i class="fas fa-ticket-alt me-2 text-primary"></i>Your Registered Events</h5>
                </div>
                <div class="card-body p-0">
                    <?php if(empty($data['registrations'])) : ?>
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times display-1 text-secondary mb-3"></i>
                            <h4 class="text-white">No registrations yet</h4>
                            <p class="text-white-50">You haven't registered for any events. Browse the events above and join the fun!</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0 align-middle">
                                <thead class="text-uppercase small text-white-50">
                                    <tr>
                                        <th class="ps-4">Event</th>
                                        <th>Category</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Pass/QR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($data['registrations'] as $reg) : ?>
                                        <tr>
                                            <td class="ps-4 fw-bold text-white"><?php echo $reg->title; ?></td>
                                            <td><span class="badge bg-secondary rounded-pill"><?php echo ucfirst($reg->category); ?></span></td>
                                            <td><?php echo date('d M Y', strtotime($reg->event_date)); ?></td>
                                            <td>
                                                <?php if($reg->status == 'confirmed'): ?>
                                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Confirmed</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($reg->status == 'confirmed'): ?>
                                                    <button class="btn btn-sm btn-outline-light rounded-pill" onclick="alert('QR Code Hash: <?php echo $reg->qrcode_hash; ?>')"><i class="fas fa-qrcode"></i> View</button>
                                                <?php else: ?>
                                                    <span class="text-white-50 small">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark border-secondary text-white">
      <div class="modal-header border-secondary bg-black">
        <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo URLROOT; ?>/dashboard/updateProfile" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
            <div class="mb-3">
                <label for="name" class="form-label text-white-50">Full Name</label>
                <input type="text" class="form-control bg-black text-white border-secondary" id="name" name="name" value="<?php echo htmlspecialchars($data['user']->name); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label text-white-50">Email Address <small>(Cannot be changed)</small></label>
                <input type="email" class="form-control bg-black text-white border-secondary" id="email" value="<?php echo htmlspecialchars($data['user']->email); ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label text-white-50">Phone Number</label>
                <input type="text" class="form-control bg-black text-white border-secondary" id="phone" name="phone" value="<?php echo htmlspecialchars($data['user']->phone); ?>">
            </div>
            <div class="mb-3">
                <label for="profile_pic" class="form-label text-white-50">Profile Picture</label>
                <input type="file" class="form-control bg-black text-white border-secondary" id="profile_pic" name="profile_pic" accept="image/*">
                <small class="text-white-50 mt-1 d-block">Upload a new picture to overwrite your current one.</small>
            </div>
        </div>
        <div class="modal-footer border-secondary">
            <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary rounded-pill btn-glow">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
