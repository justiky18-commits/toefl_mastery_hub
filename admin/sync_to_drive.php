<?php
/**
 * Sync PPT to Google Shared Drive
 * ---------------------------------
 * Upload ulang file PPT dari server ke Shared Drive.
 */

require '../config/database.php';
require '../includes/functions.php';
require '../includes/google_drive.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: materials.php?sync_error=" . urlencode("ID material tidak valid."));
    exit();
}

 $id = (int) $_GET['id'];

 $stmt = $pdo->prepare("SELECT id, title, ppt_path, drive_file_id FROM materials WHERE id = ?");
 $stmt->execute([$id]);
 $material = $stmt->fetch();

if (!$material) {
    header("Location: materials.php?sync_error=" . urlencode("Material tidak ditemukan."));
    exit();
}

if (!empty($material['drive_file_id'])) {
    header("Location: materials.php?sync_info=" . urlencode("Material ini sudah di-sync ke Google Drive."));
    exit();
}

if (empty($material['ppt_path'])) {
    header("Location: materials.php?sync_error=" . urlencode("Material ini tidak memiliki file PPT."));
    exit();
}

 $filePath = realpath("../" . $material['ppt_path']);

if (!$filePath || !file_exists($filePath)) {
    header("Location: materials.php?sync_error=" . urlencode("File PPT tidak ditemukan di server: " . $material['ppt_path']));
    exit();
}

 $fileName = basename($material['ppt_path']);

try {
    $drive_file_id = uploadToGoogleDrive($filePath, $fileName);

    $stmt = $pdo->prepare("UPDATE materials SET drive_file_id = ? WHERE id = ?");
    $stmt->execute([$drive_file_id, $id]);

    header("Location: materials.php?sync_ok=1");
    exit();

} catch (Exception $e) {
    $errorMsg = $e->getMessage();
    header("Location: materials.php?sync_error=" . urlencode($errorMsg));
    exit();
}