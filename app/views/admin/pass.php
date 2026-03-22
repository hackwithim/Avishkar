<?php require APPROOT . '/views/layouts/header.php'; ?>
<div class="d-flex" style="min-height:100vh;">
    <?php 
    $sidebarModules = $data['sidebar_modules'];
    $activePage     = $data['active_page'];
    require APPROOT . '/views/admin/partials/sidebar.php'; 
    ?>

    <main class="flex-grow-1 p-4 p-lg-5 d-flex align-items-center justify-content-center" style="background:var(--dark-bg);">
        <?php $reg = $data['reg']; ?>
        <!-- Printable Pass Card -->
        <div id="pass-card" class="card border-0 shadow-lg"
             style="width:420px; background:linear-gradient(135deg,#0d1117 0%,#0d6efd22 100%); border-radius:20px; overflow:hidden;">
            <!-- Header band -->
            <div style="background:var(--gradient-1); padding:24px 28px;">
                <h4 class="text-white fw-bold mb-0 text-uppercase letter-spacing-1">AVISHKAR '26</h4>
                <p class="text-white mb-0" style="opacity:.8;font-size:.85rem;">Event Participation Pass</p>
            </div>
            <!-- Body -->
            <div class="p-4">
                <!-- QR Code placeholder (using qrserver.com) -->
                <div class="text-center mb-4">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode($reg->qrcode_hash); ?>"
                         alt="QR Code" class="rounded border border-secondary" style="width:150px;height:150px;">
                    <p class="text-white-50 small mt-2 mb-0"><?php echo $reg->qrcode_hash; ?></p>
                </div>

                <table class="w-100" style="border-collapse:collapse;">
                    <?php
                    $fields = [
                        ['label'=>'Name',    'value'=>$reg->name],
                        ['label'=>'Email',   'value'=>$reg->email],
                        ['label'=>'Phone',   'value'=>$reg->phone ?: '—'],
                        ['label'=>'Event',   'value'=>$reg->title],
                        ['label'=>'Category','value'=>ucfirst($reg->category)],
                        ['label'=>'Date',    'value'=>date('d M Y', strtotime($reg->event_date))],
                        ['label'=>'Time',    'value'=>$reg->event_time ? date('h:i A', strtotime($reg->event_time)) : '—'],
                        ['label'=>'Venue',   'value'=>$reg->venue ?: '—'],
                        ['label'=>'Status',  'value'=>ucfirst($reg->status)],
                    ];
                    foreach($fields as $f):
                    ?>
                    <tr>
                        <td class="text-white-50 small py-1" style="width:40%;"><?php echo $f['label']; ?></td>
                        <td class="text-white fw-bold small py-1"><?php echo htmlspecialchars($f['value']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <div class="mt-4 py-2 px-3 rounded-3 text-center"
                     style="background:<?php echo $reg->status=='confirmed' ? '#19875422' : '#ffc10722'; ?>; border: 1px solid <?php echo $reg->status=='confirmed' ? '#198754' : '#ffc107'; ?>;">
                    <span class="fw-bold" style="color:<?php echo $reg->status=='confirmed' ? '#198754' : '#ffc107'; ?>;">
                        <?php echo $reg->status=='confirmed' ? '✔ CONFIRMED' : '⏳ PENDING CONFIRMATION'; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Actions (outside card, hidden on print) -->
        <div class="ms-4 d-print-none d-flex flex-column gap-3">
            <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 btn-glow">
                <i class="fas fa-print me-2"></i>Print Pass
            </button>
            <a href="<?php echo URLROOT; ?>/admin/registrations" class="btn btn-outline-light rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>
    </main>
</div>

<style>
@media print {
    nav, footer, .d-print-none { display:none !important; }
    #pass-card { box-shadow: none !important; margin:0 auto; }
    body { background:#fff !important; }
}
</style>
<?php require APPROOT . '/views/layouts/footer.php'; ?>
