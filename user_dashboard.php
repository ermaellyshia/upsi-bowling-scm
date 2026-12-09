<?php
require 'config.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}

$message = "";
$msg_type = "";

// 0. HANDLE CANCELLATION
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    // Allow cancelling Pending OR Approved bookings
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ? AND status IN ('pending', 'approved')");
    if ($stmt->execute([$cancel_id, $_SESSION['user_id']])) {
        $message = "Booking cancelled successfully.";
        $msg_type = "success";
    } else {
        $message = "Could not cancel booking. It may not exist or is already rejected.";
        $msg_type = "danger";
    }
}

// 1. HANDLE BOOKING SUBMISSION
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_booking'])) {
    $lane_id = $_POST['lane_id'];
    $date = $_POST['date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $desc = $_POST['description'];
    $user_id = $_SESSION['user_id'];

    // Handle Midnight (00:00) as 24:00:00 to represent end of day/next day start
    // This allows logic like 23:00 < 24:00 to pass
    if ($end_time == "00:00") {
        $end_time = "24:00:00";
    }

    $start_ts = strtotime("$date $start_time");
    // If 24:00:00, strtotime handles it as next day 00:00 usually, or we force it
    if ($end_time == "24:00:00") {
        $end_ts = strtotime("$date 00:00:00 +1 day");
    } else {
        $end_ts = strtotime("$date $end_time");
    }

    // Validation: Full Hour Check
    // e.g. 14:00 is :00, 14:30 is :30 not allowed
    $start_min = date('i', $start_ts);
    $end_min = date('i', $end_ts);

    if ($start_min != '00' || $end_min != '00') {
        $message = "Error: Bookings must be in full hour slots (e.g., 2:00 PM to 4:00 PM).";
        $msg_type = "danger";
    } 
    // Validation: Start Time < End Time
    elseif ($start_ts >= $end_ts) {
        $message = "Error: End time must be after start time.";
        $msg_type = "danger";
    } 
    // Validation: Past Check
    elseif ($start_ts < time()) {
        $message = "Error: You cannot book a slot in the past.";
        $msg_type = "danger";
    }
    else {
        try {
            // Check for Overlaps
            $check = $pdo->prepare("
                SELECT * FROM bookings 
                WHERE lane_id = ? 
                AND booking_date = ? 
                AND status != 'rejected' 
                AND (? < end_time AND ? > start_time)
            ");
            $check->execute([$lane_id, $date, $start_time, $end_time]);

            if ($check->rowCount() == 0) {
                $stmt = $pdo->prepare("INSERT INTO bookings (user_id, lane_id, booking_date, start_time, end_time, description) VALUES (?, ?, ?, ?, ?, ?)");
                
                if ($stmt->execute([$user_id, $lane_id, $date, $start_time, $end_time, $desc])) {
                    $message = "Success! Booking submitted for $date ($start_time - $end_time).";
                    $msg_type = "success";
                } else {
                    $message = "Database Error: Could not save booking.";
                    $msg_type = "danger";
                }
            } else {
                $message = "Slot unavailable! There is an overlapping booking.";
                $msg_type = "danger";
            }
        } catch (PDOException $e) {
            $message = "System Error: " . $e->getMessage();
            $msg_type = "danger";
        }
    }
}

// 2. SEARCH LOGIC
$search_date = isset($_GET['search_date']) ? $_GET['search_date'] : date('Y-m-d');

// Fetch Lanes
$lanes_stmt = $pdo->query("SELECT * FROM lanes WHERE status = 'active'");
$all_lanes = $lanes_stmt->fetchAll();

// Fetch My Bookings
$my_bookings = $pdo->prepare("SELECT b.*, l.lane_name FROM bookings b JOIN lanes l ON b.lane_id = l.id WHERE b.user_id = ? ORDER BY b.booking_date DESC, b.start_time DESC");
$my_bookings->execute([$_SESSION['user_id']]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard | UPSI Bowling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .timeline-item { position: relative; padding-left: 1.5rem; border-left: 2px solid #e2e8f0; padding-bottom: 1.5rem; }
        .timeline-item::before { content: ''; position: absolute; left: -5px; top: 0; width: 8px; height: 8px; border-radius: 50%; background: var(--primary-color); }
        .timeline-item:last-child { border-left: none; }
        @media print {
            body * { visibility: hidden; }
            #bookingPassModal, #bookingPassModal * { visibility: visible; }
            #bookingPassModal { position: absolute; inset: 0; }
            #bookingPassModal .modal-dialog { max-width: 100%; margin: 0; }
            #bookingPassModal .modal-content { border: 0; box-shadow: none; }
            .booking-pass-actions { display: none !important; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom navbar-dark px-4 mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="assets/img/logo.png" alt="Logo" height="40" class="me-2 d-inline-block align-text-top">
                UPSI Bowling
            </a>
            <div class="dropdown">
                <button class="btn text-white text-decoration-none dropdown-toggle d-flex align-items-center border-0 bg-transparent" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-white bg-opacity-25 rounded-circle p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <span class="fw-medium me-1"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2">
                    <li><h6 class="dropdown-header small text-muted text-uppercase">Account</h6></li>
                    <li><a class="dropdown-item text-danger rounded-2 mx-2" style="width: auto;" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show border-0 shadow-sm">
                <i class="bi bi-<?php echo $msg_type=='success'?'check-circle':'exclamation-circle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Main Content: Search & Lanes -->
            <div class="col-lg-8">
                <!-- Search Section -->
                <div class="card card-custom mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3 text-primary-custom">Find a Lane</h5>
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-9">
                                <label class="form-label text-muted small fw-bold text-uppercase">Select Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-calendar-event text-primary-custom"></i></span>
                                    <input type="date" name="search_date" class="form-control border-start-0 ps-0" value="<?php echo $search_date; ?>" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i>Search</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="text-muted mb-0">Availability for <strong class="text-dark"><?php echo date('F j, Y', strtotime($search_date)); ?></strong></h6>
                    <span class="badge bg-primary-custom rounded-pill"><?php echo count($all_lanes); ?> Lanes</span>
                </div>

                <div class="row g-3">
                    <?php foreach ($all_lanes as $lane): ?>
                        <div class="col-md-6">
                            <div class="card card-custom h-100">
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($lane['lane_name']); ?></h5>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span>
                                    </div>
                                    <p class="text-muted small mb-4 flex-grow-1"><?php echo htmlspecialchars($lane['description']); ?></p>
                                    
                                    <button class="btn btn-outline-primary w-100 rounded-pill" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#bookingModal"
                                            onclick="setBookingData('<?php echo $lane['id']; ?>', '<?php echo $lane['lane_name']; ?>')">
                                        Book Slot
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sidebar: My History -->
            <div class="col-lg-4">
                <div class="card card-custom h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4 text-primary-custom">My Bookings</h5>
                        
                        <?php if ($my_bookings->rowCount() > 0): ?>
                            <div class="ps-2">
                                <?php while($b = $my_bookings->fetch()): ?>
                                    <div class="timeline-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($b['lane_name']); ?></h6>
                                                <div class="small text-muted mb-1">
                                                    <i class="bi bi-calendar me-1"></i><?php echo $b['booking_date']; ?>
                                                </div>
                                                <div class="small text-muted">
                                                    <i class="bi bi-clock me-1"></i>
                                                    <?php echo date('g:i A', strtotime($b['start_time'])) . ' - ' . date('g:i A', strtotime($b['end_time'])); ?>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <?php 
                                                    $badgeClass = $b['status']=='approved' ? 'bg-success' : ($b['status']=='rejected' ? 'bg-danger' : 'bg-warning text-dark');
                                                ?>
                                                <span class="badge <?php echo $badgeClass; ?> rounded-pill mb-2"><?php echo ucfirst($b['status']); ?></span>
                                                <br>
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill mb-2"
                                                        data-bs-toggle="modal" data-bs-target="#bookingPassModal"
                                                        data-booking-id="<?php echo htmlspecialchars($b['id'], ENT_QUOTES); ?>"
                                                        data-lane="<?php echo htmlspecialchars($b['lane_name'], ENT_QUOTES); ?>"
                                                        data-date="<?php echo htmlspecialchars(date('F j, Y', strtotime($b['booking_date'])), ENT_QUOTES); ?>"
                                                        data-time="<?php echo htmlspecialchars(date('g:i A', strtotime($b['start_time'])) . ' - ' . date('g:i A', strtotime($b['end_time'])), ENT_QUOTES); ?>"
                                                        data-status="<?php echo htmlspecialchars(ucfirst($b['status']), ENT_QUOTES); ?>">
                                                    <i class="bi bi-qr-code me-1"></i>Booking Pass
                                                </button>
                                                
                                                <?php if($b['status'] == 'pending' || $b['status'] == 'approved'): ?>
                                                    <br>
                                                    <a href="?cancel_id=<?php echo $b['id']; ?>" class="text-danger small text-decoration-none fw-bold" onclick="return confirm('Cancel this booking?')">
                                                        <i class="bi bi-x-circle me-1"></i>Cancel
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x display-4 d-block mb-3 opacity-25"></i>
                                No booking history found.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Pass Modal -->
    <div class="modal fade" id="bookingPassModal" tabindex="-1" aria-labelledby="bookingPassTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header booking-pass-actions border-0">
                    <h5 class="modal-title fw-bold">Booking Pass</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <h5 id="bookingPassTitle" class="fw-bold text-primary-custom">UPSI Bowling Booking Pass</h5>
                    <div id="bookingPassQr" class="d-flex justify-content-center my-3" aria-label="Booking QR code"></div>
                    <div class="text-start mx-auto" style="max-width: 18rem;">
                        <div><strong>Booking:</strong> <span id="passBookingId"></span></div>
                        <div><strong>Lane:</strong> <span id="passLane"></span></div>
                        <div><strong>Date:</strong> <span id="passDate"></span></div>
                        <div><strong>Time:</strong> <span id="passTime"></span></div>
                        <div><strong>Status:</strong> <span id="passStatus"></span></div>
                    </div>
                </div>
                <div class="modal-footer booking-pass-actions border-0 justify-content-center">
                    <button type="button" class="btn btn-primary rounded-pill" onclick="window.print()"><i class="bi bi-printer me-2"></i>Print Pass</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form method="POST">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Book a Slot</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-light border d-flex align-items-center mb-4">
                            <i class="bi bi-geo-alt-fill text-primary-custom fs-4 me-3"></i>
                            <div>
                                <div class="small text-muted">Booking For</div>
                                <div class="fw-bold text-dark"><span id="modalLaneName"></span> &bull; <?php echo date('D, M j', strtotime($search_date)); ?></div>
                            </div>
                        </div>

                        <input type="hidden" name="lane_id" id="modalLaneId">
                        <input type="hidden" name="date" value="<?php echo $search_date; ?>">
                        
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">START TIME</label>
                                <select name="start_time" class="form-select" required>
                                    <option value="">Select</option>
                                    <?php 
                                    // Start time: 10 AM (10) to 11 PM (23)
                                    for($i=10; $i<=23; $i++) {
                                        $time_val = sprintf("%02d:00", $i);
                                        $time_display = date("g:00 A", strtotime($time_val));
                                        echo "<option value='$time_val'>$time_display</option>";
                                    } 
                                    ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">END TIME</label>
                                <select name="end_time" class="form-select" required>
                                    <option value="">Select</option>
                                    <?php 
                                    // End time: 11 AM (11) to 12 AM Midnight (24)
                                    for($i=11; $i<=24; $i++) {
                                        // Handle 24:00 as 00:00 if needed for time calculation, 
                                        // but visually we want 12:00 AM
                                        if($i == 24) {
                                            $time_val = "00:00"; 
                                            // Technically next day, but for slot logic usually simply 00:00
                                            // Display should be 12:00 AM
                                            $time_display = "12:00 AM";
                                        } else {
                                            $time_val = sprintf("%02d:00", $i);
                                            $time_display = date("g:00 A", strtotime($time_val));
                                        }
                                        echo "<option value='$time_val'>$time_display</option>";
                                    } 
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">PURPOSE / DESCRIPTION</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="e.g. Birthday Party, Practice..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="confirm_booking" class="btn btn-primary btn-lg shadow-sm">Confirm Booking</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" integrity="sha512-CNgIRecGo7nphbeZ04Sc13ka07paqdeTu0WR1IM4kNcpmBAUSHSQX0FslNhTDadL4O5SAGapGt4FodqL8My0mA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        function setBookingData(id, name) {
            document.getElementById('modalLaneId').value = id;
            document.getElementById('modalLaneName').innerText = name;
        }

        document.getElementById('bookingPassModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const booking = {
                id: button.dataset.bookingId,
                lane: button.dataset.lane,
                date: button.dataset.date,
                time: button.dataset.time,
                status: button.dataset.status
            };
            document.getElementById('passBookingId').textContent = '#' + booking.id;
            document.getElementById('passLane').textContent = booking.lane;
            document.getElementById('passDate').textContent = booking.date;
            document.getElementById('passTime').textContent = booking.time;
            document.getElementById('passStatus').textContent = booking.status;

            const qr = document.getElementById('bookingPassQr');
            qr.replaceChildren();
            if (window.QRCode) {
                new QRCode(qr, { text: JSON.stringify(booking), width: 200, height: 200 });
            } else {
                qr.textContent = 'QR code unavailable. Reload to try again.';
            }
        });
    </script>
</body>
</html>
