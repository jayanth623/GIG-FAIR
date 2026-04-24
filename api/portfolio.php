<?php
require_once __DIR__ . '/../includes/config.php';
startSession();
setCorsHeaders();
requireLogin();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$userId = $_SESSION['user_id'];
$db     = getDB();

switch ($action) {
    case 'add_portfolio':
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (!$title) jsonResponse(['success' => false, 'message' => 'Title is required.'], 400);
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            jsonResponse(['success' => false, 'message' => 'Please upload a project image.'], 400);
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $fileName = 'portfolio_' . $userId . '_' . time() . '.' . $ext;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_PATH . 'portfolios/' . $fileName)) {
            $stmt = $db->prepare("INSERT INTO portfolio_items (worker_id, title, description, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, $title, $description, 'portfolios/' . $fileName]);
            jsonResponse(['success' => true, 'message' => 'Portfolio item added!']);
        } else {
            jsonResponse(['success' => false, 'message' => 'Failed to move uploaded file.'], 500);
        }
        break;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) jsonResponse(['success' => false, 'message' => 'Invalid ID.'], 400);
        
        // Verify ownership
        $stmt = $db->prepare("DELETE FROM portfolio_items WHERE id = ? AND worker_id = ?");
        $stmt->execute([$id, $userId]);
        
        if ($stmt->rowCount() > 0) {
            jsonResponse(['success' => true, 'message' => 'Item deleted.']);
        } else {
            jsonResponse(['success' => false, 'message' => 'Item not found or unauthorized.'], 404);
        }
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action.'], 400);
}
