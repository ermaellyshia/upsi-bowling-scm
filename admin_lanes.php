<?php
require 'config.php';

// Check Admin Role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM lanes WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_lanes.php");
}

// Handle Add/Edit
$edit_mode = false;
$lane_name = "";
$desc = "";
$id = "";

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM lanes WHERE id=?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if($row) {
        $lane_name = $row['lane_name'];
        $desc = $row['description'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['lane_name'];
    $description = $_POST['description'];
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $stmt = $pdo->prepare("UPDATE lanes SET lane_name=?, description=? WHERE id=?");
        $stmt->execute([$name, $description, $_POST['id']]);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO lanes (lane_name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
    }
    header("Location: admin_lanes.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Lanes | UPSI Bowling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-custom navbar-dark px-4 mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">
                <img src="assets/img/logo.png" alt="Logo" height="40" class="me-2 d-inline-block align-text-top">
                Admin Panel
            </a>
            <div class="d-flex text-white align-items-center">
                <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container pb-5">
        <a href="admin_dashboard.php" class="btn btn-link text-decoration-none mb-3 px-0 fw-bold">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
        
        <div class="row g-4">
            <!-- Form Section -->
            <div class="col-lg-4">
                <div class="card card-custom h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4 text-primary-custom">
                            <?php echo $edit_mode ? "<i class='bi bi-pencil me-2'></i>Edit Lane" : "<i class='bi bi-plus-circle me-2'></i>Add New Lane"; ?>
                        </h5>
                        
                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">LANE NAME</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-tag text-primary-custom"></i></span>
                                    <input type="text" name="lane_name" class="form-control border-start-0 ps-0" value="<?php echo htmlspecialchars($lane_name); ?>" required placeholder="e.g. Lane 01">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">DESCRIPTION</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Lane details..."><?php echo htmlspecialchars($desc); ?></textarea>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary shadow-sm"><?php echo $edit_mode ? "Update Lane" : "Save Lane"; ?></button>
                                <?php if($edit_mode) echo "<a href='admin_lanes.php' class='btn btn-outline-secondary'>Cancel Edit</a>"; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- List Section -->
            <div class="col-lg-8">
                <div class="card card-custom">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4 text-primary-custom">All Configuration</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="border-0 rounded-start-2">ID</th>
                                        <th class="border-0">Name</th>
                                        <th class="border-0">Description</th>
                                        <th class="border-0 rounded-end-2 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $res = $pdo->query("SELECT * FROM lanes");
                                while($row = $res->fetch()){
                                    echo "<tr>
                                        <td><span class='text-muted small'>#{$row['id']}</span></td>
                                        <td class='fw-bold'>{$row['lane_name']}</td>
                                        <td class='small text-muted'>{$row['description']}</td>
                                        <td class='text-end'>
                                            <div class='btn-group btn-group-sm'>
                                                <a href='?edit={$row['id']}' class='btn btn-outline-warning' title='Edit'><i class='bi bi-pencil'></i></a>
                                                <a href='?delete={$row['id']}' class='btn btn-outline-danger' onclick='return confirm(\"Are you sure you want to delete this lane?\")' title='Delete'><i class='bi bi-trash'></i></a>
                                            </div>
                                        </td>
                                    </tr>";
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>