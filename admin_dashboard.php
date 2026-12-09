<?php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header("Location: index.php");

// Handle Booking Actions (Approve/Reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $status = $_GET['action'] == 'approve' ? 'approved' : 'rejected';
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $_GET['id']]);
    header("Location: admin_dashboard.php");
}

// Handle Lane CRUD (Delete)
if (isset($_GET['delete_lane'])) {
    $stmt = $pdo->prepare("DELETE FROM lanes WHERE id = ?");
    $stmt->execute([$_GET['delete_lane']]);
    header("Location: admin_dashboard.php");
}

// Handle Lane CRUD (Create)
if (isset($_POST['add_lane'])) {
    $stmt = $pdo->prepare("INSERT INTO lanes (lane_name, description) VALUES (?, ?)");
    $stmt->execute([$_POST['lane_name'], $_POST['desc']]);
    header("Location: admin_dashboard.php");
}

$bookings = $pdo->query("SELECT b.*, u.full_name, l.lane_name FROM bookings b JOIN users u ON b.user_id = u.id JOIN lanes l ON b.lane_id = l.id ORDER BY b.status ASC, b.booking_date DESC")->fetchAll();
$lanes = $pdo->query("SELECT * FROM lanes")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard | UPSI Bowling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-custom navbar-dark px-4 mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="assets/img/logo.png" alt="Logo" height="40" class="me-2 d-inline-block align-text-top">
                Admin Panel
            </a>
            <div class="d-flex text-white align-items-center">
                <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        
        <!-- Bookings Section -->
        <div class="card card-custom mb-5">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-bold text-primary-custom mb-0">Booking Management</h5>
                    <span class="badge bg-primary-custom rounded-pill"><?php echo count($bookings); ?> Total</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="border-0 rounded-start-2">User</th>
                                <th class="border-0">Lane</th>
                                <th class="border-0">Date & Time</th>
                                <th class="border-0">Description</th>
                                <th class="border-0">Status</th>
                                <th class="border-0 rounded-end-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($bookings as $b): ?>
                            <tr class="<?php echo $b['status']=='pending' ? 'table-warning' : ''; ?>">
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($b['full_name']); ?></div>
                                    <div class="small text-muted">ID: <?php echo $b['user_id']; ?></div>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($b['lane_name']); ?></span></td>
                                <td>
                                    <div class="small fw-bold"><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></div>
                                    <div class="small text-muted"><?php echo date('g:i A', strtotime($b['start_time'])) . ' - ' . date('g:i A', strtotime($b['end_time'])); ?></div>
                                </td>
                                <td class="small text-muted fst-italic"><?php echo htmlspecialchars($b['description']); ?></td>
                                <td>
                                    <?php 
                                        $badgeClass = $b['status']=='approved' ? 'bg-success' : ($b['status']=='rejected' ? 'bg-danger' : 'bg-warning text-dark');
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?> rounded-pill px-3"><?php echo ucfirst($b['status']); ?></span>
                                </td>
                                <td>
                                    <?php if($b['status'] == 'pending'): ?>
                                        <div class="btn-group btn-group-sm">
                                            <a href="?action=approve&id=<?php echo $b['id']; ?>" class="btn btn-success" title="Approve"><i class="bi bi-check-lg"></i></a>
                                            <a href="?action=reject&id=<?php echo $b['id']; ?>" class="btn btn-outline-danger" title="Reject"><i class="bi bi-x-lg"></i></a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small"><i class="bi bi-check2-all"></i></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Create Lane -->
            <div class="col-md-6">
                <div class="card card-custom h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4 text-primary-custom">Add New Lane</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">LANE NAME</label>
                                <input type="text" name="lane_name" class="form-control" placeholder="e.g. Lane 05" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">DESCRIPTION</label>
                                <input type="text" name="desc" class="form-control" placeholder="e.g. VIP Lane with Bumpers">
                            </div>
                            <button type="submit" name="add_lane" class="btn btn-primary w-100 mt-2">
                                <i class="bi bi-plus-lg me-2"></i>Create Lane
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Manage Lanes -->
            <div class="col-md-6">
                <div class="card card-custom h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4 text-primary-custom">Existing Lanes</h5>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach($lanes as $l): ?>
                                <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 border">
                                    <div class="fw-bold"><?php echo htmlspecialchars($l['lane_name']); ?></div>
                                    <div class="btn-group btn-group-sm">
                                        <a href="admin_lanes.php?edit=<?php echo $l['id']; ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                        <a href="?delete_lane=<?php echo $l['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Delete this lane?')"><i class="bi bi-trash"></i></a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>
</html>