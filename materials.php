<?php
require 'config/database.php';
require 'includes/functions.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

 $stmt = $pdo->query("SELECT * FROM materials ORDER BY id ASC");
 $materials = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materials - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(180deg, #e8f4ff 0%, #f4f7f6 100%); font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: #071a3d; color: white; position: fixed; width: 250px; z-index: 1000; border-right: 1px solid rgba(255,255,255,0.08); }
        .sidebar a { color: #d9e8ff; text-decoration: none; padding: 18px 25px; display: block; transition: 0.3s; font-size: 1.05rem; }
        .sidebar a:hover, .sidebar a.active { background: linear-gradient(90deg, #00a8ff 0%, #00ffc8 100%); color: #071a3d; }
        .main-content { margin-left: 250px; padding: 32px; }
        
        .module-card { border: none; border-radius: 22px; box-shadow: 0 20px 50px rgba(15,23,42,0.08); transition: 0.35s; overflow: hidden; }
        .module-card:hover { transform: translateY(-6px); box-shadow: 0 25px 60px rgba(15,23,42,0.12); }
        .card-img-top { height: 180px; object-fit: cover; background-color: #071a3d; }
        .card-img-default { height: 180px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #071a3d 0%, #3b5978 100%); color: rgba(255,255,255,0.2); font-size: 4rem; }
        .badge-video { position: absolute; top: 15px; right: 15px; background: linear-gradient(135deg, #ff4d6d 0%, #ff8c60 100%); color: white; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; }
        .category-badge { position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #00a8ff 0%, #00ffc8 100%); color: #071a3d; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; }
    </style>
</head>
<body>
    <!-- Sidebar dengan Bootstrap Icons -->
    <div class="sidebar">
        <h4 class="p-4 border-bottom border-secondary">TOEFL Hub</h4>
        <a href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="materials.php" class="active"><i class="bi bi-book"></i> Materials</a>
        <a href="practice.php"><i class="bi bi-pencil-square"></i> Practice Test</a>
        <a href="games.php"><i class="bi bi-controller"></i> Games</a>
        <a href="leaderboard.php"><i class="bi bi-trophy"></i> Leaderboard</a>
        <a href="logout.php" class="text-danger mt-auto" onclick="return confirm('Are you sure you want to logout?')"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2 class="fw-bold mb-3" data-aos="fade-up"><i class="bi bi-journal-bookmark-fill text-primary me-2"></i>TOEFL Learning Modules</h2>
        <p class="text-muted mb-4" data-aos="fade-up">Choose a module to start learning. Modules include text, images, and video explanations.</p>
        
        <div class="row g-4">
            <?php if(empty($materials)): ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">Belum ada materi yang ditambahkan oleh Admin.</div>
                </div>
            <?php else: ?>
                <?php foreach($materials as $index => $m): 
                    // Menggunakan null coalescing ?? null agar tidak error jika kolom belum ada di DB
                    $m_image = $m['image_path'] ?? null;
                    $m_video = $m['video_url'] ?? null;
                ?>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="<?= ($index % 3) * 100; ?>">
                    <div class="card module-card h-100">
                        <div class="position-relative">
                            <!-- Cek apakah ada gambar, jika tidak tampilkan default icon -->
                            <?php if(!empty($m_image)): ?>
                                <img src="<?= htmlspecialchars($m_image) ?>" class="card-img-top" alt="Material Image">
                            <?php else: ?>
                                <div class="card-img-default">
                                    <i class="bi bi-book"></i>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Badge Kategori -->
                            <span class="category-badge"><?= htmlspecialchars($m['category']) ?></span>
                            
                            <!-- Badge Video (Muncul jika ada link YouTube) -->
                            <?php if(!empty($m_video)): ?>
                                <span class="badge-video"><i class="bi bi-play-circle-fill"></i> Video</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="fw-bold mb-2 text-dark"><?= htmlspecialchars($m['title']) ?></h5>
                            <p class="text-muted flex-grow-1"><?= substr(strip_tags($m['content']), 0, 100) ?>...</p>
                            <a href="view_material.php?id=<?= $m['id'] ?>" class="btn btn-outline-primary mt-3 w-100 fw-bold">
                                <i class="bi bi-eye me-1"></i> Read Material
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    
    <!-- AUDIO PLAYER FLOATING WIDGET -->
    <?php require 'includes/audio_player.php'; ?>
</body>
</html>