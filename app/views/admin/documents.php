<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    $current_folder_id = $data['current_folder'] ? $data['current_folder']->id : null;
    ?>

    <main class="flex-grow-1 p-4 p-lg-5" style="background:var(--dark-bg); overflow-x:hidden;">
        <?php flash('doc_success'); ?>
        <?php flash('doc_error'); ?>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h1 class="fw-bold text-white mb-1"><i class="fas fa-folder-open text-primary me-2"></i> Document Hub</h1>
                <p class="text-white-50 mb-0">Manage shared document links, structured folders, and secure vaults.</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-light rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addFolderModal">
                    <i class="fas fa-folder-plus me-2"></i>New Folder
                </button>
                <button class="btn btn-primary rounded-pill px-4 btn-glow fw-bold" data-bs-toggle="modal" data-bs-target="#addDocumentModal">
                    <i class="fas fa-plus me-2"></i>New Document
                </button>
            </div>
        </div>

        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-dark border border-secondary p-3 rounded-4" style="background:rgba(255,255,255,0.02) !important;">
                <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>/admin/documents" class="text-info text-decoration-none fw-bold"><i class="fas fa-home me-1"></i> Root</a></li>
                <?php foreach($data['breadcrumbs'] as $idx => $bc): ?>
                    <?php if($idx === count($data['breadcrumbs']) - 1): ?>
                        <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($bc->name); ?></li>
                    <?php else: ?>
                        <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>/admin/documents?folder=<?php echo $bc->id; ?>" class="text-info text-decoration-none"><?php echo htmlspecialchars($bc->name); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>

        <?php if(!empty($data['folders']) || !empty($data['documents'])): ?>
            <!-- Folders Section -->
            <?php if(!empty($data['folders'])): ?>
                <h6 class="text-white-50 text-uppercase letter-spacing-1 small fw-bold mb-3"><i class="fas fa-folder me-2"></i> Folders</h6>
                <div class="row g-3 mb-5">
                    <?php foreach($data['folders'] as $folder): ?>
                        <div class="col-md-4 col-lg-3">
                            <div class="card bg-dark border-secondary hover-card h-100 position-relative p-3" style="border-radius:1rem;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-black border border-secondary" style="width:40px;height:40px;">
                                        <i class="fas fa-folder text-warning fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <a href="<?php echo URLROOT; ?>/admin/documents?folder=<?php echo $folder->id; ?>" class="stretched-link text-decoration-none text-white fw-bold mb-0 d-block text-truncate"><?php echo htmlspecialchars($folder->name); ?></a>
                                    </div>
                                    <?php if($folder->created_by == $_SESSION['user_id'] || isSuperAdmin() || $data['user_tier'] <= 2): ?>
                                        <a href="<?php echo URLROOT; ?>/admin/delete_folder/<?php echo $folder->id; ?>" class="text-danger z-2 position-relative px-2 py-1 bg-black rounded" onclick="return confirm('Delete this folder and ALL its contents?');" title="Delete Folder">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Documents Section -->
            <?php if(!empty($data['documents'])): ?>
                <h6 class="text-white-50 text-uppercase letter-spacing-1 small fw-bold mb-3"><i class="fas fa-file-alt me-2"></i> Documents</h6>
                <div class="row g-4">
                    <?php foreach($data['documents'] as $doc): ?>
                        <?php 
                            $isBypassed = isSuperAdmin() || $data['user_tier'] <= 2;
                            $isUnlocked = in_array($doc->id, $_SESSION['unlocked_docs'] ?? []);
                            $isFree = empty($doc->password);
                            $canView = $isBypassed || $isUnlocked || $isFree;

                            // Determine Icon based on URL
                            $docIcon = 'fa-file-alt text-info';
                            $urlLower = strtolower($doc->url);
                            if(strpos($urlLower, 'drive.google.com') !== false) { $docIcon = 'fab fa-google-drive text-success'; }
                            if(strpos($urlLower, 'docs.google.com') !== false) { $docIcon = 'fas fa-file-word text-primary'; }
                            if(strpos($urlLower, 'notion.site') !== false || strpos($urlLower, 'notion.so') !== false) { $docIcon = 'fas fa-book-open text-white'; }
                            if(strpos($urlLower, 'github.com') !== false) { $docIcon = 'fab fa-github text-white'; }
                            if(strpos($urlLower, 'figma.com') !== false) { $docIcon = 'fab fa-figma text-danger'; }
                            if(!$isFree) { $docIcon = 'fa-lock text-warning'; }
                        ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card bg-dark border-secondary h-100 hover-card p-4 position-relative overflow-hidden" style="border-radius: 1.2rem; <?php echo $doc->is_pinned ? 'border-color: rgba(255, 193, 7, 0.5) !important;' : ''; ?>">
                                <?php if($doc->is_pinned): ?>
                                    <div class="position-absolute" style="top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255, 193, 7, 0.1); filter: blur(30px); border-radius: 50%;"></div>
                                <?php else: ?>
                                    <div class="position-absolute" style="top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 229, 255, 0.1); filter: blur(30px); border-radius: 50%;"></div>
                                <?php endif; ?>
                                
                                <div class="d-flex justify-content-between align-items-start mb-3 z-1">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-black border border-secondary flex-shrink-0" style="width:50px; height:50px;">
                                        <i class="<?php echo $docIcon; ?> fs-4"></i>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <?php if($doc->tag): ?>
                                            <span class="badge bg-secondary opacity-75 d-flex align-items-center"><i class="fas fa-tag me-1 small"></i><?php echo htmlspecialchars($doc->tag); ?></span>
                                        <?php endif; ?>
                                        <?php if(isSuperAdmin() || $data['user_tier'] <= 2): ?>
                                            <a href="<?php echo URLROOT; ?>/admin/toggle_document_pin/<?php echo $doc->id; ?>" class="btn btn-sm <?php echo $doc->is_pinned ? 'text-warning' : 'text-white-50'; ?>" title="Toggle Pin">
                                                <i class="fas fa-thumbtack"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if($doc->uploaded_by == $_SESSION['user_id'] || $isBypassed): ?>
                                            <a href="<?php echo URLROOT; ?>/admin/delete_document/<?php echo $doc->id; ?>" class="btn btn-sm text-danger" onclick="return confirm('Permanently delete this document link?');" title="Delete Document">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <h4 class="fw-bold text-white mb-1 z-1 position-relative"><?php echo htmlspecialchars($doc->title); ?></h4>
                                <p class="text-white-50 small mb-4 z-1 position-relative">
                                    Added by <span class="text-white"><?php echo htmlspecialchars($doc->uploader_name); ?></span> on <?php echo date('M d, Y', strtotime($doc->created_at)); ?>
                                </p>

                                <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 z-1 position-relative">
                                    <?php if($canView): ?>
                                        <a href="<?php echo htmlspecialchars($doc->url); ?>" target="_blank" class="btn <?php echo $doc->is_pinned ? 'btn-outline-warning' : 'btn-outline-info'; ?> rounded-pill w-100 fw-bold">
                                            <i class="fas fa-external-link-alt me-2"></i>Open Document
                                        </a>
                                        <?php if(!$isFree && $isBypassed): ?>
                                            <p class="text-warning small text-center mt-3 fw-bold mb-0"><i class="fas fa-key me-1"></i> Pass: <?php echo htmlspecialchars($doc->password); ?></p>
                                            <p class="text-white-50 text-center mb-0" style="font-size:0.65rem;">(Bypassed via High-Tier clearance)</p>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <button class="btn btn-warning rounded-pill w-100 fw-bold btn-glow text-dark" data-bs-toggle="modal" data-bs-target="#unlockModal<?php echo $doc->id; ?>">
                                            <i class="fas fa-unlock me-2"></i>Unlock Document
                                        </button>
                                        
                                        <!-- Unlock Modal -->
                                        <div class="modal fade" id="unlockModal<?php echo $doc->id; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content overflow-hidden border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(24px); border-radius: 1.5rem;">
                                                    <div class="position-absolute" style="top: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255, 193, 7, 0.15); filter: blur(40px); border-radius: 50%;"></div>
                                                    
                                                    <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
                                                        <h5 class="modal-title fw-bold text-warning text-uppercase small letter-spacing-1"><i class="fas fa-lock me-2"></i> Secure Document Access</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="<?php echo URLROOT; ?>/admin/unlock_document/<?php echo $doc->id; ?>" method="POST" class="position-relative z-1">
                                                        <div class="modal-body p-4 text-center">
                                                            <h6 class="text-white mb-4">Enter the passphrase for <span class="fw-bold text-primary">"<?php echo htmlspecialchars($doc->title); ?>"</span></h6>
                                                            <input type="password" name="password" class="form-control bg-transparent text-center text-white border-warning p-3 fw-bold" placeholder="•••••••••" required>
                                                        </div>
                                                        <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
                                                            <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-warning px-4 fw-bold text-dark rounded-pill shadow-sm"><i class="fas fa-key me-2"></i> Authenticate Phase</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center py-5 mt-4">
                <i class="fas fa-folder-open display-1 text-secondary opacity-50 mb-3"></i>
                <h4 class="text-white-50">This location is empty.</h4>
                <p class="text-white-50 small">Create a new folder or deploy a document link here.</p>
            </div>
        <?php endif; ?>
    </main>
</div>

<!-- Add Folder Modal -->
<div class="modal fade" id="addFolderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content overflow-hidden border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(24px); border-radius: 1.5rem;">
      <div class="position-absolute" style="top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(255, 193, 7, 0.15); filter: blur(40px); border-radius: 50%;"></div>
      <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
        <h5 class="modal-title fw-bold letter-spacing-1 text-warning text-uppercase small"><i class="fas fa-folder-plus me-2"></i> Create New Folder</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo URLROOT; ?>/admin/add_folder" method="POST" class="position-relative z-1">
        <input type="hidden" name="parent_id" value="<?php echo $current_folder_id; ?>">
        <div class="modal-body p-4">
            <div class="col-md-12">
                <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Folder Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control bg-transparent text-white border-secondary p-3" placeholder="e.g. Design Assets" required>
            </div>
        </div>
        <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
            <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn px-4 bg-warning text-dark fw-bold rounded-pill shadow-sm hover-glow"><i class="fas fa-check me-2"></i> Create Folder</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add Document Modal -->
<div class="modal fade" id="addDocumentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content overflow-hidden border-0 shadow-lg" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(24px); border-radius: 1.5rem;">
      <div class="position-absolute" style="top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(0, 229, 255, 0.15); filter: blur(40px); border-radius: 50%;"></div>
      <div class="modal-header border-bottom border-secondary border-opacity-25 pb-3">
        <h5 class="modal-title fw-bold letter-spacing-1 text-info text-uppercase small"><i class="fas fa-cloud-upload-alt me-2"></i> Deploy New Document Link</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?php echo URLROOT; ?>/admin/add_document" method="POST" class="position-relative z-1">
        <input type="hidden" name="folder_id" value="<?php echo $current_folder_id; ?>">
        <div class="modal-body p-4">
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Document Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control bg-transparent text-white border-secondary p-3" placeholder="e.g. Master Schedule Outline" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Tag <span class="text-white-50 fw-normal text-none text-lowercase">(Optional)</span></label>
                    <select name="tag" class="form-select bg-dark text-white border-secondary p-3">
                        <option value="">-- None --</option>
                        <option value="Urgent">Urgent</option>
                        <option value="Reference">Reference</option>
                        <option value="Finance">Finance</option>
                        <option value="Design">Design</option>
                        <option value="Meeting Notes">Meeting Notes</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">External Link/URL <span class="text-danger">*</span></label>
                    <input type="url" name="url" class="form-control bg-transparent text-white border-secondary p-3" placeholder="https://docs.google.com/... or similar" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label text-white-50 small fw-bold text-uppercase letter-spacing-1">Encryption Password <span class="text-white-50 fw-normal text-none text-lowercase">(Leave blank for Public Access)</span></label>
                    <input type="text" name="password" class="form-control bg-transparent text-white border-secondary p-3" placeholder="Enter a password to lock this link">
                </div>
            </div>
            <div class="alert alert-info bg-transparent border-info text-info mt-4 mb-0 small">
                <i class="fas fa-info-circle me-2"></i> Super Admins & Event Core members bypass password checks automatically.
            </div>
        </div>
        <div class="modal-footer border-secondary border-opacity-25 px-4 pb-4 pt-2">
            <button type="button" class="btn text-white-50 fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn px-4 bg-info text-dark fw-bold rounded-pill shadow-sm hover-glow"><i class="fas fa-satellite-dish me-2"></i> Broadcast Link</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
