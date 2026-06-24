<?php
require '../config/database.php';
require '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

 $totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
 $totalMaterials = $pdo->query("SELECT COUNT(*) FROM materials")->fetchColumn();
 $totalQuizzes  = $pdo->query("SELECT COUNT(*) FROM quizzes")->fetchColumn();
 $avgScore      = $pdo->query("SELECT AVG(score) FROM scores")->fetchColumn();
 $recentUsers   = $pdo->query("SELECT * FROM users ORDER BY id DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .sidebar {
            min-height: 100vh; background: #1e272e; color: white;
            position: fixed; width: 250px;
        }
        .sidebar a {
            color: #d2dae2; text-decoration: none; padding: 18px 25px;
            display: block; transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active { background: #e74c3c; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="p-4 border-bottom border-secondary">Admin Panel</h4>
        <a href="index.php" class="active">📊 Dashboard</a>
        <a href="materials.php">📚 Manage Materials</a>
        <a href="../logout.php" class="text-danger" onclick="return confirm('Are you sure you want to logout?')">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4">Dashboard Analytics</h2>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card p-4 text-white bg-primary">
                    <h6>Total Students</h6>
                    <h2 class="fw-bold mb-0"><?= $totalUsers ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 text-white bg-success">
                    <h6>Materials</h6>
                    <h2 class="fw-bold mb-0"><?= $totalMaterials ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 text-white bg-warning">
                    <h6>Quizzes</h6>
                    <h2 class="fw-bold mb-0"><?= $totalQuizzes ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 text-white bg-danger">
                    <h6>Avg Score</h6>
                    <h2 class="fw-bold mb-0"><?= round($avgScore) ?></h2>
                </div>
            </div>
        </div>

        <div class="card p-4">
            <h5 class="fw-bold mb-3">Recent Users</h5>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Join Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentUsers as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <span class="badge bg-<?= $u['role'] == 'admin' ? 'danger' : 'primary' ?>">
                                <?= $u['role'] ?>
                            </span>
                        </td>
                        <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>