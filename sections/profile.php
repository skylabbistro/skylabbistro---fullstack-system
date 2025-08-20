<?php
require_once '../config/databaseConnector.php';
require_once '../user_section/ProfileSection.php';
require_once '../user_section/UserProfileManager.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$userId = $_SESSION['user_id'] ?? null;

// AJAX endpoints for profile updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    if (!$userId) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Not authenticated']);
        exit;
    }
    $manager = new UserProfileManager($conn);
    $action = $_POST['action'];

    try {
        if ($action === 'upload_image') {
            if (!isset($_FILES['profile_image']) || empty($_FILES['profile_image']['name'])) {
                echo json_encode(['success' => false, 'error' => 'No image uploaded']);
                exit;
            }
            $uploadsDir = '../uploads/profile/';
            if (!file_exists($uploadsDir)) {
                @mkdir($uploadsDir, 0755, true);
            }
            $tmp = $_FILES['profile_image']['tmp_name'];
            $maxSize = 5 * 1024 * 1024;
            if ($_FILES['profile_image']['size'] > $maxSize) {
                echo json_encode(['success' => false, 'error' => 'Image too large (max 5MB)']);
                exit;
            }
            $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $allowed, true)) {
                echo json_encode(['success' => false, 'error' => 'Invalid image type']);
                exit;
            }
            // Prefer JPG target for consistency; fall back to original extension if GD is unavailable
            $targetJpg = $uploadsDir . $userId . '.jpg';
            $savedPath = $targetJpg;
            $converted = false;
            if ($ext === 'jpg' || $ext === 'jpeg') {
                // Already JPEG
                move_uploaded_file($tmp, $targetJpg);
                $converted = true;
            } else {
                // Try converting to JPG if GD functions exist
                $img = null;
                if ($ext === 'png' && function_exists('imagecreatefrompng')) $img = imagecreatefrompng($tmp);
                elseif ($ext === 'gif' && function_exists('imagecreatefromgif')) $img = imagecreatefromgif($tmp);
                elseif ($ext === 'webp' && function_exists('imagecreatefromwebp')) $img = imagecreatefromwebp($tmp);
                if ($img) {
                    imagejpeg($img, $targetJpg, 90);
                    imagedestroy($img);
                    $converted = true;
                } else {
                    // GD not available or format unsupported: keep original extension
                    $targetOriginal = $uploadsDir . $userId . '.' . $ext;
                    if (!move_uploaded_file($tmp, $targetOriginal)) {
                        echo json_encode(['success' => false, 'error' => 'Failed to save image']);
                        exit;
                    }
                    $savedPath = $targetOriginal;
                }
            }
            $ok = $manager->updateImage($userId, $savedPath);
            echo json_encode(['success' => (bool)$ok, 'image' => $savedPath]);
            exit;
        }

        if ($action === 'update_basic_info') {
            $data = [
                'first_name' => trim($_POST['first_name'] ?? ''),
                'last_name' => trim($_POST['last_name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
            ];
            $ok = $manager->updateBasicInfo($userId, $data);
            echo json_encode(['success' => (bool)$ok, 'data' => $data]);
            exit;
        }

        if ($action === 'update_bio') {
            $bio = trim($_POST['bio'] ?? '');
            $ok = $manager->updateBio($userId, $bio);
            echo json_encode(['success' => (bool)$ok, 'bio' => $bio]);
            exit;
        }

        if ($action === 'update_personal_info') {
            $data = [
                'birth_date' => $_POST['birth_date'] ?? null,
                'gender' => $_POST['gender'] ?? null,
                'preferred_language' => $_POST['preferred_language'] ?? 'English',
            ];
            $ok = $manager->updatePersonalInfo($userId, $data);
            echo json_encode(['success' => (bool)$ok, 'data' => $data]);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'Unknown action']);
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

// Render HTML section for GET
$profileSection = new ProfileSection($conn, $userId);
echo $profileSection->render();
