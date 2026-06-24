<?php
require 'config/database.php';
require 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

 $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
 $stmt->execute([$_SESSION['user_id']]);
 $user = $stmt->fetch();

 $stmt = $pdo->prepare("SELECT AVG(score) as avg_score, COUNT(id) as total_practice FROM scores WHERE user_id = ?");
 $stmt->execute([$_SESSION['user_id']]);
 $scoreData = $stmt->fetch();
 $avgScore = round($scoreData['avg_score'] ?? 0);
 $practiceCount = $scoreData['total_practice'] ?? 0;
 $predictedScore = calculateToeflScore($avgScore);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: linear-gradient(180deg, #e8f4ff 0%, #f4f7f6 100%); font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: #071a3d; color: white; position: fixed; width: 250px; z-index: 1000; border-right: 1px solid rgba(255,255,255,0.08); }
        .sidebar h4 { font-size: 1.35rem; letter-spacing: 0.03em; }
        .sidebar a { color: #d9e8ff; text-decoration: none; padding: 18px 25px; display: block; transition: 0.3s; font-size: 1.05rem; }
        .sidebar a:hover, .sidebar a.active { background: linear-gradient(90deg, #00a8ff 0%, #00ffc8 100%); color: #071a3d; }
        .main-content { margin-left: 250px; padding: 0; }
        
        .carousel-item { height: 360px; border-radius: 0 0 24px 24px; overflow: hidden; position: relative; }
        .carousel-item img { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.55); }
        .carousel-caption { top: 50%; transform: translateY(-50%); bottom: auto; }
        
        .menu-card { background: white; border: none; border-radius: 22px; box-shadow: 0 20px 50px rgba(15,23,42,0.08); transition: 0.35s; cursor: pointer; text-align: center; padding: 28px 20px; }
        .menu-card:hover { transform: translateY(-6px); box-shadow: 0 25px 55px rgba(0,168,255,0.18); border: 1px solid rgba(0, 168, 255, 0.18); }
        .menu-card i { font-size: 2.7rem; margin-bottom: 16px; display: block; }
        .menu-card h5 { color: #071a3d; }
        
        .stat-card { border: none; border-radius: 18px; box-shadow: 0 20px 40px rgba(15,23,42,0.08); color: white; min-height: 190px; }
        .stat-icon { font-size: 3rem; opacity: 0.25; position: absolute; right: 20px; bottom: 15px; }
        
        .section-title { font-weight: 800; color: #071a3d; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; }
        .content-wrapper { padding: 32px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="p-4 border-bottom border-secondary">TOEFL Hub</h4>
        <a href="dashboard.php" class="active"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="materials.php"><i class="bi bi-book"></i> Materials</a>
        <a href="practice.php"><i class="bi bi-pencil-square"></i> Practice Test</a>
        <a href="games.php"><i class="bi bi-controller"></i> Games</a>
        <a href="leaderboard.php"><i class="bi bi-trophy"></i> Leaderboard</a>
        <a href="logout.php" class="text-danger mt-auto" onclick="return confirm('Are you sure you want to logout?')"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="main-content">
        <div id="heroSlider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b" alt="Study 1">
                    <div class="carousel-caption">
                        <h1 class="fw-bold display-5" data-aos="fade-up">Welcome back, <?= htmlspecialchars($user['name']) ?>!</h1>
                        <p class="lead" data-aos="fade-up" data-aos-delay="100">Your journey to mastering TOEFL starts here. Keep up the good work!</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="Study 2">
                    <div class="carousel-caption">
                        <h1 class="fw-bold display-5">Interactive Learning</h1>
                        <p class="lead">Read materials, watch videos, and play educational games.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173" alt="Study 3">
                    <div class="carousel-caption">
                        <h1 class="fw-bold display-5">Real Test Simulation</h1>
                        <p class="lead">Experience a 150-question timed test, just like the real TOEFL iBT.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <div class="content-wrapper">
            <div class="row mb-5" data-aos="fade-up">
                <div class="col-md-12">
                    <div class="p-4 bg-white rounded-3 shadow-sm border-start border-primary border-4">
                        <h4 class="fw-bold text-primary">About TOEFL Mastery Hub</h4>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            TOEFL Mastery Hub is a premium EdTech platform designed to help you achieve your target TOEFL score. 
                            We combine comprehensive learning modules (Structure, Written Expression, Reading, and Listening) with gamified learning experiences. 
                            Take untimed practices for deep study or challenge yourself with our full 150-question timed simulation.
                        </p>
                    </div>
                </div>
            </div>

            <h3 class="section-title"><i class="bi bi-grid-3x3-gap-fill text-primary"></i> Explore Features</h3>
            <div class="row g-4 mb-5">
                <div class="col-md-3" data-aos="zoom-in">
                    <a href="materials.php" class="text-decoration-none">
                        <div class="menu-card">
                            <i class="bi bi-journal-text text-primary"></i>
                            <h5 class="fw-bold text-dark">Learning Materials</h5>
                            <small class="text-muted">8 Modules & Video Lessons</small>
                        </div>
                    </a>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
                    <a href="practice.php" class="text-decoration-none">
                        <div class="menu-card">
                            <i class="bi bi-clipboard-check text-success"></i>
                            <h5 class="fw-bold text-dark">Practice Test</h5>
                            <small class="text-muted">150 Questions Simulation</small>
                        </div>
                    </a>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
                    <a href="games.php" class="text-decoration-none">
                        <div class="menu-card">
                            <i class="bi bi-joystick text-warning"></i>
                            <h5 class="fw-bold text-dark">Educational Games</h5>
                            <small class="text-muted">Grammar Battle & More</small>
                        </div>
                    </a>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
                    <a href="leaderboard.php" class="text-decoration-none">
                        <div class="menu-card">
                            <i class="bi bi-award text-danger"></i>
                            <h5 class="fw-bold text-dark">Leaderboard</h5>
                            <small class="text-muted">Top Students Ranking</small>
                        </div>
                    </a>
                </div>
            </div>

            <h3 class="section-title"><i class="bi bi-graph-up-arrow text-primary"></i> Your Performance</h3>
            <div class="row g-4 mb-4">
                <div class="col-md-4" data-aos="fade-right">
                    <div class="card stat-card p-4 position-relative bg-primary">
                        <div class="stat-icon">🎯</div>
                        <h6 class="text-white-50">Current Average Score</h6>
                        <h2 class="fw-bold mb-0"><?= $avgScore ?> / 100</h2>
                        <div class="progress mt-3" style="height: 6px;">
                            <div class="progress-bar bg-light" style="width: <?= $avgScore ?>%;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card stat-card p-4 position-relative bg-success">
                        <div class="stat-icon">✍️</div>
                        <h6 class="text-white-50">Total Practices Done</h6>
                        <h2 class="fw-bold mb-0"><?= $practiceCount ?></h2>
                        <small>Keep up the momentum!</small>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-left">
                    <div class="card stat-card p-4 position-relative bg-warning">
                        <div class="stat-icon">🎓</div>
                        <h6 class="text-white-50">Predicted TOEFL iBT</h6>
                        <h2 class="fw-bold mb-0"><?= $predictedScore ?> / 120</h2>
                        <small>Estimated based on your scores</small>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8" data-aos="fade-up">
                    <div class="card p-4 border-0 shadow-sm h-100">
                        <h5 class="mb-3 fw-bold">Skill Progress Overview</h5>
                        <canvas id="progressChart" height="120"></canvas>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card p-4 border-0 shadow-sm bg-primary text-white h-100 d-flex flex-column justify-content-center text-center">
                        <i class="bi bi-fire display-4 text-warning mb-3"></i>
                        <h5 class="fw-bold">Daily Challenge</h5>
                        <p>Complete today's Grammar Battle to earn 50 XP and maintain your streak!</p>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar bg-light" style="width: 40%;"></div>
                        </div>
                        <a href="games.php" class="btn btn-light text-primary fw-bold">Start Challenge</a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5 mb-4 text-muted small">
                &copy; 2024 TOEFL Mastery Hub. Built with PHP & MySQL.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        const ctx = document.getElementById('progressChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Grammar', 'Written Exp.', 'Reading', 'Listening'],
                datasets: [{
                    label: 'Mastery Score',
                    data: [75, 60, 85, 50],
                    backgroundColor: ['#00a8ff', '#2ecc71', '#f39c12', '#e74c3c']
                }]
            },
            options: { 
                scales: { y: { beginAtZero: true, max: 100 } }, 
                plugins: { legend: { display: false } } 
            }
        });
    </script>
    
    <!-- AUDIO PLAYER FLOATING WIDGET -->
    <?php require 'includes/audio_player.php'; ?>
</body>
</html>