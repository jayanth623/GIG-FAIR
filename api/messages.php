<?php
require_once __DIR__ . '/../includes/config.php';
startSession();
setCorsHeaders();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

  // ─── DIRECT HIRE MESSAGE ──────────────────────────────────
  case 'direct_hire':
    requireRole('employer');
    $user     = currentUser();
    $worker_id= (int)($_POST['worker_id'] ?? 0);
    $title    = trim($_POST['title'] ?? '');
    $budget   = (float)($_POST['budget'] ?? 0);
    $message  = trim($_POST['message'] ?? '');

    if (!$worker_id || !$title || !$message) {
        jsonResponse(['success'=>false,'message'=>'All fields are required.'],400);
    }

    $db = getDB();
    $fullMsg = "<b>Direct Job Offer: " . htmlspecialchars($title) . "</b>\n";
    $fullMsg .= "<b>Offer Amount:</b> ₹" . number_format($budget) . "\n\n";
    $fullMsg .= htmlspecialchars($message);

    $stmt = $db->prepare("INSERT INTO messages (sender_id, receiver_id, message, is_read) VALUES (?, ?, ?, 0)");
    if ($stmt->execute([$user['id'], $worker_id, $fullMsg])) {
        // Create notification for worker
        createNotification($worker_id, 'message', 'New Direct Job Offer!', $user['name'] . ' sent you a job offer for ₹' . number_format($budget), '/GIG_FAIR/dashboard.php#messages');
        jsonResponse(['success'=>true, 'message'=>'Offer sent!']);
    }

    jsonResponse(['success'=>false,'message'=>'Failed to send offer.'],500);

  // ─── GET CONVERSATIONS LIST ──────────────────────────────
  case 'get_conversations':
    requireLogin();
    $user = currentUser();
    $db = getDB();
    $stmt = $db->prepare("
      SELECT DISTINCT 
        CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as other_user_id,
        u.name as other_user_name, u.avatar as other_user_avatar
      FROM messages m
      JOIN users u ON u.id = (CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END)
      WHERE sender_id = ? OR receiver_id = ?
      ORDER BY m.created_at DESC
    ");
    $stmt->execute([$user['id'], $user['id'], $user['id'], $user['id']]);
    jsonResponse(['success'=>true, 'data'=>$stmt->fetchAll()]);

  // ─── GET MESSAGES ────────────────────────────────────────
  case 'get_messages':
    requireLogin();
    $user = currentUser();
    $other = (int)($_GET['other_user_id'] ?? 0);
    if (!$other) jsonResponse(['success'=>false,'message'=>'Other user ID required.'],400);
    
    $db = getDB();
    $stmt = $db->prepare("
      SELECT * FROM messages 
      WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
      ORDER BY created_at ASC
    ");
    $stmt->execute([$user['id'], $other, $other, $user['id']]);
    
    // Mark as read
    $db->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ? AND is_read = 0")
       ->execute([$other, $user['id']]);

    jsonResponse(['success'=>true, 'data'=>$stmt->fetchAll()]);

  default:
    jsonResponse(['success'=>false,'message'=>'Action not supported.'],400);
}
