<?php require 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <style>
        :root { --neon: #00a8ff; --dark: #1e272e; --soft: #f2f9ff; --green: #28c76f; --blue: #3b82f6; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(180deg, #e8f4ff 0%, #f8f9fa 100%); }
        .hero { background: linear-gradient(135deg, #071a3d 0%, #00a8ff 100%); color: white; padding: 120px 0; }
        .btn-neon { background: var(--neon); color: white; border: none; padding: 12px 30px; border-radius: 30px; font-weight: bold; transition: 0.3s; }
        .btn-neon:hover { background: #0097e6; color: white; transform: translateY(-2px); box-shadow: 0 5px 20px rgba(0,168,255,0.4); }
        .btn-outline-light { color: white !important; border-color: rgba(255,255,255,0.75) !important; }
        .btn-outline-light:hover { background: rgba(255,255,255,0.12) !important; }
        .feature-card { border: none !important; border-radius: 24px !important; box-shadow: 0 25px 60px rgba(15,23,42,0.08) !important; transition: 0.35s !important; color: white !important; min-height: 220px !important; padding: 28px !important; }
        .feature-card:hover { transform: translateY(-6px) !important; box-shadow: 0 30px 65px rgba(15,23,42,0.12) !important; }
        .feature-card.blue { background: linear-gradient(135deg, #0c4fce 0%, #3aa8ff 100%) !important; }
        .feature-card.green { background: linear-gradient(135deg, #1fa66e 0%, #50d4a7 100%) !important; }
        .feature-card.cyan { background: linear-gradient(135deg, #1296b3 0%, #6fcfe2 100%) !important; }
        .feature-card h4, .feature-card p { color: #ffffff !important; }
        .feature-card .card-icon { width: 64px !important; height: 64px !important; border-radius: 18px !important; background: rgba(255,255,255,0.18) !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; margin-bottom: 20px !important; font-size: 1.6rem !important; color: white !important; }
        .navbar { box-shadow: 0 12px 35px rgba(15,23,42,0.08) !important; }
        .section-title { position: relative; margin-bottom: 2rem; font-weight: 700; }
        .section-title::after { content: ''; position: absolute; left: 50%; transform: translateX(-50%); bottom: -10px; width: 70px; height: 4px; background: var(--neon); border-radius: 99px; }
        .text-accent { color: var(--neon) !important; }
        .btn-primary { background: var(--neon); border-color: transparent; color: #ffffff; }
        .btn-primary:hover { background: #0097e6; color: #ffffff; }
        footer { background: #071a3d; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(7,26,61,0.95);">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="index.php">TOEFL Mastery Hub</a>
            <div class="d-flex">
                <?php if(isLoggedIn()): ?>
                    <a href="<?= isAdmin() ? 'admin/index.php' : 'dashboard.php' ?>" class="btn btn-outline-light me-2">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light me-2">Login</a>
                    <a href="register.php" class="btn btn-primary">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero text-center">
        <div class="container" data-aos="fade-up">
            <h1 class="display-3 fw-bold mb-4">Master TOEFL with Smart Learning</h1>
            <p class="lead mb-5">Improve your Listening, Structure, and Reading skills with interactive practice tests, games, and modern learning tools.</p>
            <a href="register.php" class="btn-neon btn-lg me-2">Get Started</a>
            <a href="login.php" class="btn btn-outline-light btn-lg px-4">Try Demo</a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold" data-aos="fade-up">Why Choose Us?</h2>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-right">
                    <div class="feature-card blue h-100">
                        <div class="card-icon"><i class="bi bi-image"></i></div>
                        <h4 class="mb-3">Interactive Materials</h4>
                        <p class="mb-0">Comprehensive 8 modules covering Structure, Written Expression, Reading, and Listening strategies.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up">
                    <div class="feature-card green h-100">
                        <div class="card-icon"><i class="bi bi-layout-text-window-reverse"></i></div>
                        <h4 class="mb-3">Gamified Learning</h4>
                        <p class="mb-0">Play Grammar Battle and earn XP. Learning TOEFL has never been this engaging.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-left">
                    <div class="feature-card cyan h-100">
                        <div class="card-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
                        <h4 class="mb-3">Real Test Simulation</h4>
                        <p class="mb-0">Experience timed TOEFL tests with instant scoring and weakness analysis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 TOEFL Mastery Hub.Group 11 and Group 12.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>
</body>
</html>