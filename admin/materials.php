<?php
/**
 * Admin - Manage Materials
 * Upload PPT (download) + PDF (preview via PDF.js)
 */
require '../config/database.php';
require '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../login.php");
    exit();
}

// ================================================================
// HANDLE ADD
// ================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {

    $title     = sanitize($_POST['title'] ?? '');
    $category  = sanitize($_POST['category'] ?? '');
    $content   = $_POST['content'] ?? '';
    $video_url = sanitize($_POST['video_url'] ?? '');

    $image_path = null;
    $ppt_path   = null;
    $pdf_path   = null;

    if (!is_dir('../uploads')) {
        mkdir('../uploads', 0777, true);
    }

    // Upload Gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir    = "../uploads/";
        $image_name    = time() . '_img_' . basename($_FILES["image"]["name"]);
        $target_file   = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = 'uploads/' . $image_name;
            }
        }
    }

    // Upload PPT
    if (isset($_FILES['ppt_file']) && $_FILES['ppt_file']['error'] == 0) {
        $target_dir  = "../uploads/";
        $ppt_name    = time() . '_ppt_' . basename($_FILES["ppt_file"]["name"]);
        $target_file = $target_dir . $ppt_name;
        $pptFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($pptFileType, ['ppt', 'pptx'])) {
            if (move_uploaded_file($_FILES["ppt_file"]["tmp_name"], $target_file)) {
                $ppt_path = 'uploads/' . $ppt_name;
            }
        }
    }

    // Upload PDF
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {
        $target_dir  = "../uploads/";
        $pdf_name    = time() . '_pdf_' . basename($_FILES["pdf_file"]["name"]);
        $target_file = $target_dir . $pdf_name;
        $pdfFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if ($pdfFileType === 'pdf') {
            if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
                $pdf_path = 'uploads/' . $pdf_name;
            }
        }
    }

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO materials (title, category, content, video_url, image_path, ppt_path, pdf_path)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$title, $category, $content, $video_url, $image_path, $ppt_path, $pdf_path]);
        header("Location: materials.php?success=1");
        exit();
    } catch (PDOException $e) {
        $error_message = 'Gagal: ' . $e->getMessage();
    }
}

// ================================================================
// HANDLE UPDATE
// ================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

    $id        = $_POST['id'];
    $title     = sanitize($_POST['title']);
    $category  = sanitize($_POST['category']);
    $content   = $_POST['content'];
    $video_url = sanitize($_POST['video_url']);

    $stmt_old = $pdo->prepare("SELECT image_path, ppt_path, pdf_path FROM materials WHERE id = ?");
    $stmt_old->execute([$id]);
    $old_data   = $stmt_old->fetch();
    $image_path = $old_data['image_path'];
    $ppt_path   = $old_data['ppt_path'];
    $pdf_path   = $old_data['pdf_path'];

    // Gambar Baru
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir    = "../uploads/";
        $image_name    = time() . '_img_' . basename($_FILES["image"]["name"]);
        $target_file   = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                if ($old_data['image_path'] && file_exists("../" . $old_data['image_path'])) unlink("../" . $old_data['image_path']);
                $image_path = 'uploads/' . $image_name;
            }
        }
    }

    // PPT Baru
    if (isset($_FILES['ppt_file']) && $_FILES['ppt_file']['error'] == 0) {
        $target_dir  = "../uploads/";
        $ppt_name    = time() . '_ppt_' . basename($_FILES["ppt_file"]["name"]);
        $target_file = $target_dir . $ppt_name;
        $pptFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($pptFileType, ['ppt', 'pptx'])) {
            if (move_uploaded_file($_FILES["ppt_file"]["tmp_name"], $target_file)) {
                if ($old_data['ppt_path'] && file_exists("../" . $old_data['ppt_path'])) unlink("../" . $old_data['ppt_path']);
                $ppt_path = 'uploads/' . $ppt_name;
            }
        }
    }

    // PDF Baru
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {
        $target_dir  = "../uploads/";
        $pdf_name    = time() . '_pdf_' . basename($_FILES["pdf_file"]["name"]);
        $target_file = $target_dir . $pdf_name;
        $pdfFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if ($pdfFileType === 'pdf') {
            if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
                if ($old_data['pdf_path'] && file_exists("../" . $old_data['pdf_path'])) unlink("../" . $old_data['pdf_path']);
                $pdf_path = 'uploads/' . $pdf_name;
            }
        }
    }

    $stmt = $pdo->prepare(
        "UPDATE materials SET title=?, category=?, content=?, video_url=?, image_path=?, ppt_path=?, pdf_path=? WHERE id=?"
    );
    $stmt->execute([$title, $category, $content, $video_url, $image_path, $ppt_path, $pdf_path, $id]);
    header("Location: materials.php?updated=1");
    exit();
}

// ================================================================
// HANDLE DELETE
// ================================================================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt_old = $pdo->prepare("SELECT image_path, ppt_path, pdf_path FROM materials WHERE id = ?");
    $stmt_old->execute([$id]);
    $old = $stmt_old->fetch();
    if ($old) {
        if ($old['image_path'] && file_exists("../" . $old['image_path'])) unlink("../" . $old['image_path']);
        if ($old['ppt_path'] && file_exists("../" . $old['ppt_path'])) unlink("../" . $old['ppt_path']);
        if ($old['pdf_path'] && file_exists("../" . $old['pdf_path'])) unlink("../" . $old['pdf_path']);
    }
    $pdo->prepare("DELETE FROM materials WHERE id = ?")->execute([$id]);
    header("Location: materials.php?deleted=1");
    exit();
}

// ================================================================
// EDIT MODE & FETCH
// ================================================================
 $edit_mode = false;
 $edit_data = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $stmt = $pdo->prepare("SELECT * FROM materials WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch();
}

 $materials = $pdo->query("SELECT * FROM materials ORDER BY id DESC")->fetchAll();

 $alert_html = '';
if (isset($_GET['success']))  $alert_html = '<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Material berhasil ditambahkan.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
if (isset($_GET['updated']))  $alert_html = '<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Material berhasil diperbarui.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
if (isset($_GET['deleted']))  $alert_html = '<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Material berhasil dihapus.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Materials - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: #1e272e; color: white; position: fixed; width: 250px; z-index: 100; }
        .sidebar a { color: #d2dae2; text-decoration: none; padding: 18px 25px; display: block; transition: 0.3s; font-size: 1.1rem; }
        .sidebar a:hover, .sidebar a.active { background: #e74c3c; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .material-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
        .upload-hint { font-size: 0.8rem; color: #6c757d; margin-top: 4px; }
        .note-editor { border-radius: 8px !important; }
        .note-editor .note-toolbar { border-radius: 8px 8px 0 0 !important; background: #f8f9fa !important; }
        .note-editor.is-invalid { border: 2px solid #dc3545 !important; }
        .info-box { background: #e8f4fd; border: 1px solid #b6d4fe; border-radius: 10px; padding: 14px 18px; font-size: 0.85rem; color: #034c8c; }
        .info-box i { color: #0d6efd; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4 class="p-4 border-bottom border-secondary">Admin Panel</h4>
        <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="materials.php" class="active"><i class="bi bi-book"></i> Manage Materials</a>
        <a href="../logout.php" class="text-danger" onclick="return confirm('Logout?')"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4"><i class="bi bi-journal-text me-2"></i>Manage Materials</h2>
        <?= $alert_html ?>

        <!-- FORM -->
        <div class="card p-4 mb-4">
            <?php if ($edit_mode): ?>
                <h5 class="mb-3 text-warning"><i class="bi bi-pencil-square me-1"></i> Edit: <?= htmlspecialchars($edit_data['title']) ?></h5>
            <?php else: ?>
                <h5 class="mb-3"><i class="bi bi-plus-circle me-1"></i> Add New Material</h5>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="materialForm" novalidate>
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error_message) ?></div>
                <?php endif; ?>
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Material Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g., Structure Part 1"
                               value="<?= $edit_mode ? htmlspecialchars($edit_data['title']) : '' ?>" required>
                        <div class="invalid-feedback">Title wajib diisi.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="" disabled selected>-- Pilih --</option>
                            <?php foreach (['Introduction', 'Structure', 'Written Expression', 'Reading', 'Listening'] as $c): ?>
                                <option value="<?= $c ?>" <?= $edit_mode && $edit_data['category'] == $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Pilih category.</div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">YouTube Video URL (Optional)</label>
                        <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=XXXXX"
                               value="<?= $edit_mode ? htmlspecialchars($edit_data['video_url']) : '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Upload Image (Optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <?php if ($edit_mode && $edit_data['image_path']): ?>
                            <div class="upload-hint text-success">Current: <a href="../<?= $edit_data['image_path'] ?>" target="_blank">View</a></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- PPT + PDF Upload -->
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-bold">Upload PPT/PPTX <span class="text-muted fw-normal">(untuk download)</span></label>
                        <input type="file" name="ppt_file" class="form-control" accept=".ppt,.pptx">
                        <?php if ($edit_mode && !empty($edit_data['ppt_path'])): ?>
                            <div class="upload-hint text-success">Current: <a href="../<?= htmlspecialchars($edit_data['ppt_path']) ?>" target="_blank">Download</a></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-bold">Upload PDF <span class="text-danger fw-normal">*</span> <span class="text-muted fw-normal">(untuk preview slide)</span></label>
                        <input type="file" name="pdf_file" class="form-control" accept=".pdf">
                        <?php if ($edit_mode && !empty($edit_data['pdf_path'])): ?>
                            <div class="upload-hint text-success">Current: <a href="../<?= htmlspecialchars($edit_data['pdf_path']) ?>" target="_blank">View PDF</a></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="info-box mb-3">
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>Cara convert PPT ke PDF:</strong> Buka file PPT di PowerPoint / Google Slides → File → <strong>Save as</strong> / <strong>Download</strong> → pilih format <strong>PDF</strong>. Upload kedua file di atas.
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                    <textarea name="content" id="materialContent" class="form-control" rows="10"><?= $edit_mode ? $edit_data['content'] : '' ?></textarea>
                    <div id="contentError" class="text-danger mt-1" style="display:none;"><i class="bi bi-exclamation-circle me-1"></i>Content wajib diisi.</div>
                </div>

                <?php if ($edit_mode): ?>
                    <button type="submit" name="update" value="update" class="btn btn-warning fw-bold"><i class="bi bi-save me-1"></i> Update</button>
                    <a href="materials.php" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i> Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add" value="add" class="btn btn-primary fw-bold"><i class="bi bi-plus-lg me-1"></i> Add Material</button>
                <?php endif; ?>
            </form>
        </div>

        <!-- TABLE -->
        <div class="card p-4">
            <h5 class="mb-3">Existing Materials</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Video</th>
                            <th>Files</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($materials as $m): ?>
                        <tr>
                            <td><?= $m['id'] ?></td>
                            <td>
                                <?php if ($m['image_path']): ?>
                                    <img src="../<?= $m['image_path'] ?>" class="material-img" alt="">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($m['title']) ?></strong></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($m['category']) ?></span></td>
                            <td>
                                <?php if ($m['video_url']): ?>
                                    <a href="<?= $m['video_url'] ?>" target="_blank" class="btn btn-sm btn-outline-danger"><i class="bi bi-youtube"></i></a>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($m['pdf_path'])): ?>
                                    <span class="badge bg-success me-1" title="PDF tersedia untuk preview"><i class="bi bi-file-earmark-pdf"></i> PDF</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary me-1" title="Tidak ada PDF"><i class="bi bi-file-earmark-pdf"></i> No PDF</span>
                                <?php endif; ?>

                                <?php if (!empty($m['ppt_path'])): ?>
                                    <span class="badge bg-primary" title="PPT tersedia untuk download"><i class="bi bi-file-earmark-ppt"></i> PPT</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary" title="Tidak ada PPT"><i class="bi bi-file-earmark-ppt"></i> No PPT</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="materials.php?edit=<?= $m['id'] ?>" class="btn btn-sm btn-warning fw-bold"><i class="bi bi-pencil"></i></a>
                                <a href="materials.php?delete=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus material ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($materials)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada material.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#materialContent').summernote({
                height: 400, minHeight: 200, maxHeight: 800,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture']],
                    ['view', ['fullscreen', 'codeview']],
                    ['undo', ['undo', 'redo']]
                ],
                placeholder: 'Tulis konten material di sini...',
                callbacks: {
                    onChange: function (contents) {
                        if ($(contents).text().trim().length > 0) {
                            $('#contentError').hide();
                            $('.note-editor').removeClass('is-invalid');
                        }
                    }
                }
            });

            $('#materialForm').on('submit', function (e) {
                var isValid = true;
                if ($('input[name="title"]').val().trim() === '') { $('input[name="title"]').addClass('is-invalid'); isValid = false; }
                else { $('input[name="title"]').removeClass('is-invalid'); }
                if (!$('select[name="category"]').val()) { $('select[name="category"]').addClass('is-invalid'); isValid = false; }
                else { $('select[name="category"]').removeClass('is-invalid'); }
                var text = $($('#materialContent').summernote('code')).text().trim();
                if (text.length === 0) {
                    e.preventDefault(); e.stopImmediatePropagation();
                    $('#contentError').show(); $('.note-editor').addClass('is-invalid'); isValid = false;
                    $('.note-editor')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return false;
                } else { $('#contentError').hide(); $('.note-editor').removeClass('is-invalid'); }
                if (!isValid) { e.preventDefault(); e.stopImmediatePropagation(); return false; }
            });

            $('input[name="title"]').on('input', function () { if ($(this).val().trim()) $(this).removeClass('is-invalid'); });
            $('select[name="category"]').on('change', function () { if ($(this).val()) $(this).removeClass('is-invalid'); });
        });
    </script>
</body>
</html>