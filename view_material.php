<?php
/**
 * View Material — Student Page
 * Preview: PDF.js (100% lokal, tanpa external service)
 */
require 'config/database.php';
require 'includes/functions.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

 $material = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM materials WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $material = $stmt->fetch();
}

if (!$material) {
    die('<div class="container py-5"><div class="alert alert-danger text-center">
        <h4><i class="bi bi-exclamation-circle me-2"></i>Material Tidak Ditemukan</h4>
        <a href="student/materials.php" class="btn btn-primary mt-3"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div></div>');
}

// YouTube embed
 $youtube_embed = null;
if (!empty($material['video_url'])) {
    preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|v\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $material['video_url'], $matches);
    if (!empty($matches[1])) {
        $youtube_embed = 'https://www.youtube.com/embed/' . $matches[1];
    }
}

 $userIsAdmin = isAdmin();
 $backUrl = $userIsAdmin ? 'admin/materials.php' : 'student/materials.php';
 $homeUrl = $userIsAdmin ? 'admin/index.php' : 'student/dashboard.php';
 $navLabel = $userIsAdmin ? 'Admin Panel' : 'TOEFL Mastery Hub';

 $has_pdf  = !empty($material['pdf_path']);
 $has_ppt  = !empty($material['ppt_path']);
 $pdf_url  = $has_pdf ? $material['pdf_path'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($material['title']) ?> - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- PDF.js Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; background: #f0f2f5; font-family: 'Inter', 'Segoe UI', sans-serif; color: #2d3436; }

        .top-nav {
            background: #1e272e; padding: 14px 30px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 12px rgba(0,0,0,0.25);
        }
        .top-nav a { color: #d2dae2; text-decoration: none; font-weight: 500; transition: color 0.3s; font-size: 0.95rem; }
        .top-nav a:hover { color: #e74c3c; }
        .nav-brand { color: white !important; font-size: 1.15rem; font-weight: 700; }
        .nav-links { display: flex; gap: 20px; align-items: center; }

        .breadcrumb-bar { background: white; padding: 14px 0; border-bottom: 1px solid #e2e8f0; }
        .breadcrumb-bar .container { max-width: 1100px; }
        .breadcrumb-item a { color: #4a90d9; text-decoration: none; }

        .material-card {
            background: white; border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06); overflow: hidden; max-width: 1100px; margin: 0 auto;
        }
        .material-header {
            background: linear-gradient(135deg, #1e272e, #2d3436);
            color: white; padding: 30px 35px;
        }
        .material-header h2 { font-size: 1.7rem; font-weight: 700; margin: 10px 0 0 0; }
        .material-header img { border-radius: 10px; max-height: 180px; object-fit: cover; margin-top: 15px; }
        .material-body { padding: 35px; }

        .content-text { line-height: 1.95; font-size: 1.05rem; }
        .content-text p { margin-bottom: 14px; }
        .content-text ul, .content-text ol { padding-left: 28px; margin-bottom: 14px; }
        .content-text li { margin-bottom: 5px; }
        .content-text img { max-width: 100%; border-radius: 8px; margin: 10px 0; }

        .section-divider { border: none; height: 2px; background: linear-gradient(to right, #e2e8f0, transparent); margin: 35px 0; }

        /* ── PDF Viewer ── */
        .pdf-section {
            border: 2px solid #e2e8f0; border-radius: 16px; overflow: hidden; background: #525659;
        }
        .pdf-toolbar {
            background: #1e272e; color: white; padding: 10px 20px;
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
        }
        .pdf-toolbar .toolbar-group { display: flex; align-items: center; gap: 8px; }
        .pdf-toolbar .page-info { font-size: 0.9rem; min-width: 100px; text-align: center; }
        .pdf-toolbar .btn-pdf {
            background: rgba(255,255,255,0.15); color: white; border: none;
            padding: 6px 12px; border-radius: 6px; cursor: pointer; transition: 0.2s; font-size: 0.85rem;
        }
        .pdf-toolbar .btn-pdf:hover { background: #e74c3c; }
        .pdf-toolbar .btn-pdf:disabled { opacity: 0.4; cursor: not-allowed; }
        .pdf-canvas-container {
            width: 100%; overflow: auto; text-align: center;
            padding: 20px; max-height: 900px; background: #525659;
        }
        .pdf-canvas-container canvas {
            display: block; margin: 0 auto 15px auto;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            border-radius: 4px;
        }
        .pdf-loading {
            text-align: center; padding: 60px 20px; color: white;
        }
        .pdf-loading .spinner-border { width: 3rem; height: 3rem; }

        /* Fallback */
        .no-preview-box { text-align: center; padding: 50px 20px; color: #718096; }
        .no-preview-box i { font-size: 3.5rem; margin-bottom: 12px; display: block; color: #a0aec0; }

        /* Video */
        .video-section h5 { font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
        .video-iframe-container {
            position: relative; width: 100%; padding-bottom: 56.25%; height: 0;
            overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.12); background: black;
        }
        .video-iframe-container iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; }

        .back-section { max-width: 1100px; margin: 0 auto; }

        @media (max-width: 768px) {
            .top-nav { padding: 12px 16px; flex-wrap: wrap; gap: 8px; }
            .nav-links { gap: 12px; font-size: 0.85rem; }
            .material-header { padding: 20px; }
            .material-header h2 { font-size: 1.3rem; }
            .material-body { padding: 20px; }
            .pdf-toolbar { flex-direction: column; align-items: stretch; }
            .pdf-toolbar .toolbar-group { justify-content: center; }
        }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav class="top-nav">
        <a href="<?= $homeUrl ?>" class="nav-brand"><i class="bi bi-mortarboard-fill me-2"></i><?= $navLabel ?></a>
        <div class="nav-links">
            <a href="<?= $homeUrl ?>"><i class="bi bi-grid me-1"></i> Dashboard</a>
            <a href="<?= $backUrl ?>"><i class="bi bi-book me-1"></i> Materials</a>
            <a href="logout.php"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
        </div>
    </nav>

    <!-- BREADCRUMB -->
    <div class="breadcrumb-bar">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $homeUrl ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= $backUrl ?>">Materials</a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($material['title']) ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="container py-4">
        <div class="material-card">
            <div class="material-header">
                <span class="badge bg-warning text-dark"><i class="bi bi-tag me-1"></i><?= htmlspecialchars($material['category']) ?></span>
                <h2><?= htmlspecialchars($material['title']) ?></h2>
                <?php if ($material['image_path']): ?>
                    <img src="<?= htmlspecialchars($material['image_path']) ?>" alt="">
                <?php endif; ?>
            </div>

            <div class="material-body">
                <!-- Text Content -->
                <div class="content-text"><?= $material['content'] ?></div>

                <!-- ─── PDF PREVIEW ─── -->
                <?php if ($has_pdf || $has_ppt): ?>
                <hr class="section-divider">

                <?php if ($has_pdf): ?>
                    <!-- ✅ PDF tersedia → Preview dengan PDF.js -->
                    <div class="pdf-section" id="pdfSection">
                        <div class="pdf-toolbar">
                            <div class="toolbar-group">
                                <span style="font-weight:600;"><i class="bi bi-file-earmark-pdf me-1"></i> Slides</span>
                            </div>
                            <div class="toolbar-group">
                                <button class="btn-pdf" id="btnPrev" onclick="changePage(-1)" disabled>
                                    <i class="bi bi-chevron-left"></i> Prev
                                </button>
                                <span class="page-info" id="pageInfo">Loading...</span>
                                <button class="btn-pdf" id="btnNext" onclick="changePage(1)" disabled>
                                    Next <i class="bi bi-chevron-right"></i>
                                </button>
                            </div>
                            <div class="toolbar-group">
                                <button class="btn-pdf" onclick="zoomOut()" title="Zoom Out">
                                    <i class="bi bi-zoom-out"></i>
                                </button>
                                <span class="page-info" id="zoomInfo">100%</span>
                                <button class="btn-pdf" onclick="zoomIn()" title="Zoom In">
                                    <i class="bi bi-zoom-in"></i>
                                </button>
                                <?php if ($has_ppt): ?>
                                    <a href="<?= htmlspecialchars($material['ppt_path']) ?>" class="btn-pdf" download title="Download PPT">
                                        <i class="bi bi-download me-1"></i> PPT
                                    </a>
                                <?php endif; ?>
                                <a href="<?= htmlspecialchars($material['pdf_path']) ?>" class="btn-pdf" download title="Download PDF">
                                    <i class="bi bi-download me-1"></i> PDF
                                </a>
                            </div>
                        </div>

                        <div class="pdf-canvas-container" id="pdfContainer">
                            <div class="pdf-loading" id="pdfLoading">
                                <div class="spinner-border text-light" role="status"></div>
                                <p class="mt-3 mb-0">Memuat slides...</p>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- ❌ Tidak ada PDF → Fallback -->
                    <div class="no-preview-box" style="border: 2px dashed #cbd5e0; border-radius: 16px;">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <p class="fw-bold fs-5 mb-1">Preview Tidak Tersedia</p>
                        <p class="mb-3">File PDF belum di-upload oleh admin, sehingga slide tidak bisa ditampilkan langsung.</p>
                        <?php if ($has_ppt): ?>
                            <a href="<?= htmlspecialchars($material['ppt_path']) ?>" class="btn btn-primary" download>
                                <i class="bi bi-download me-1"></i> Download PPT
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php endif; ?>

                <!-- ─── YOUTUBE VIDEO ─── -->
                <?php if ($youtube_embed): ?>
                <hr class="section-divider">
                <div class="video-section">
                    <h5><i class="bi bi-youtube text-danger"></i> Video Lesson</h5>
                    <div class="video-iframe-container">
                        <iframe src="<?= $youtube_embed ?>"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>

        <div class="back-section mt-4 pb-4">
            <a href="<?= $backUrl ?>" class="btn btn-outline-dark">
                <i class="bi bi-arrow-left me-1"></i> Back to Materials
            </a>
        </div>
    </div>

    <?php include 'includes/audio_player.php'; ?>

    <!-- ════════════════════════════════════════════ -->
    <!-- PDF.js RENDERING ENGINE                    -->
    <!-- ════════════════════════════════════════════ -->
    <?php if ($has_pdf): ?>
    <script>
        // Set worker path untuk PDF.js
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        var pdfDoc = null;
        var currentPage = 1;
        var totalPages = 0;
        var scale = 1.2;
        var isRendering = false;

        // Inisialisasi PDF
        var pdfUrl = '<?= htmlspecialchars($pdf_url) ?>';

        async function initPdf() {
            var loading = document.getElementById('pdfLoading');
            var container = document.getElementById('pdfContainer');

            try {
                pdfDoc = await pdfjsLib.getDocument(pdfUrl).promise;
                totalPages = pdfDoc.numPages;
                document.getElementById('pageInfo').textContent = 'Page ' + currentPage + ' / ' + totalPages;

                // Hapus loading spinner
                if (loading) loading.style.display = 'none';

                // Render halaman pertama
                await renderPage(currentPage);

                // Aktifkan tombol navigasi
                updateButtons();

            } catch (error) {
                if (loading) loading.style.display = 'none';
                container.innerHTML = '<div style="text-align:center; padding:40px; color:white;">' +
                    '<i class="bi bi-exclamation-triangle" style="font-size:3rem; color:#ffc107;"></i>' +
                    '<p class="mt-3">Gagal memuat PDF. File mungkin rusak atau path salah.</p>' +
                    '<a href="' + pdfUrl + '" class="btn btn-sm btn-light mt-2"><i class="bi bi-download me-1"></i> Download PDF</a>' +
                    '</div>';
            }
        }

        async function renderPage(pageNum) {
            if (isRendering) return;
            isRendering = true;

            var container = document.getElementById('pdfContainer');
            var page = await pdfDoc.getPage(pageNum);

            // Hitung ukuran viewport berdasarkan scale
            var viewport = page.getViewport({ scale: scale });

            // Buat canvas
            var canvas = document.createElement('canvas');
            var ctx = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            canvas.style.maxWidth = '100%';
            canvas.style.height = 'auto';

            // Hapus canvas lama
            var oldCanvas = container.querySelector('canvas');
            if (oldCanvas) oldCanvas.remove();

            container.appendChild(canvas);

            // Render ke canvas
            await page.render({
                canvasContext: ctx,
                viewport: viewport
            }).promise;

            isRendering = false;

            // Update info
            document.getElementById('pageInfo').textContent = 'Page ' + currentPage + ' / ' + totalPages;
            document.getElementById('zoomInfo').textContent = Math.round(scale * 100 / 1.2) + '%';
            updateButtons();

            // Scroll ke atas canvas
            canvas.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function changePage(delta) {
            var newPage = currentPage + delta;
            if (newPage >= 1 && newPage <= totalPages) {
                currentPage = newPage;
                renderPage(currentPage);
            }
        }

        function zoomIn() {
            if (scale < 3) {
                scale += 0.2;
                renderPage(currentPage);
            }
        }

        function zoomOut() {
            if (scale > 0.4) {
                scale -= 0.2;
                renderPage(currentPage);
            }
        }

        function updateButtons() {
            document.getElementById('btnPrev').disabled = (currentPage <= 1);
            document.getElementById('btnNext').disabled = (currentPage >= totalPages);
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') changePage(-1);
            if (e.key === 'ArrowRight') changePage(1);
            if (e.key === '+' || e.key === '=') zoomIn();
            if (e.key === '-') zoomOut();
        });

        // Jalankan saat halaman siap
        document.addEventListener('DOMContentLoaded', initPdf);
    </script>
    <?php endif; ?>

</body>
</html>