<?php
require 'config/database.php';
require 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

// Ambil data leaderboard: Nama, Skor Tertinggi, dan Jumlah Tes
 $stmt = $pdo->query("SELECT u.name, MAX(s.score) as hs, COUNT(s.id) as tests FROM users u JOIN scores s ON u.id = s.user_id GROUP BY u.id ORDER BY hs DESC LIMIT 10");
 $leaders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: #1e272e; color: white; position: fixed; width: 250px; z-index: 1000; }
        .sidebar a { color: #d2dae2; text-decoration: none; padding: 18px 25px; display: block; transition: 0.3s; font-size: 1.1rem; }
        .sidebar a:hover, .sidebar a.active { background: #00a8ff; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table > :not(caption) > * > * { padding: 1rem 0.75rem; }
        .rank-icon { font-size: 1.5rem; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="p-4 border-bottom border-secondary">TOEFL Hub</h4>
        <a href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="materials.php"><i class="bi bi-book"></i> Materials</a>
        <a href="practice.php"><i class="bi bi-pencil-square"></i> Practice Test</a>
        <a href="games.php"><i class="bi bi-controller"></i> Games</a>
        <a href="leaderboard.php" class="active"><i class="bi bi-trophy"></i> Leaderboard</a>
        <a href="logout.php" class="text-danger mt-auto" onclick="return confirm('Are you sure you want to logout?')"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4" data-aos="fade-up"><i class="bi bi-trophy-fill text-warning me-2"></i>Weekly Leaderboard</h2>
        
        <div class="card p-4" data-aos="fade-up">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-muted">
                            <th width="10%">Rank</th>
                            <th>Student Name</th>
                            <th width="15%" class="text-center">Tests Taken</th>
                            <th width="15%" class="text-end">Highest Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($leaders)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="bi bi-emoji-frown fs-3 d-block mb-2"></i>
                                    No scores yet. Be the first to take a test!
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($leaders as $i => $l): ?>
                            <tr>
                                <td class="fw-bold">
                                    <?php if($i == 0): ?>
                                        <i class="bi bi-trophy-fill text-warning rank-icon"></i>
                                    <?php elseif($i == 1): ?>
                                        <i class="bi bi-award-fill text-secondary rank-icon"></i>
                                    <?php elseif($i == 2): ?>
                                        <i class="bi bi-award-fill rank-icon" style="color: #cd7f32;"></i>
                                    <?php else: ?>
                                        <span class="text-muted ps-2"><?= $i+1 ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($l['name']) ?></td>
                                <td class="text-center text-muted"><?= $l['tests'] ?> Tests</td>
                                <td class="text-end"><span class="badge bg-primary fs-6 p-2"><?= $l['hs'] ?> / 100</span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>
    
    <!-- AUDIO PLAYER FLOATING WIDGET -->
    <?php require 'includes/audio_player.php'; ?>
</body>
</html>