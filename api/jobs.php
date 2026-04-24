<?php
require_once __DIR__ . '/../includes/config.php';
startSession();
setCorsHeaders();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

  // ─── POST A JOB ───────────────────────────────────────────
  case 'post_job':
    requireRole('employer');
    $user     = currentUser();
    $title    = trim($_POST['title'] ?? '');
    $cat_id   = (int)($_POST['category_id'] ?? 0);
    $desc     = trim($_POST['description'] ?? '');
    $type     = $_POST['job_type'] ?? 'one_time';
    $min      = (float)($_POST['budget_min'] ?? 0);
    $max      = (float)($_POST['budget_max'] ?? 0);
    $city     = trim($_POST['city'] ?? '');

    if (!$title || !$cat_id || !$desc || !$city) {
        jsonResponse(['success'=>false,'message'=>'All required fields must be filled.'],400);
    }

    $db = getDB();
    $stmt = $db->prepare("INSERT INTO jobs (employer_id, category_id, title, description, budget_min, budget_max, job_type, city, status) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'open')");
    $stmt->execute([$user['id'], $cat_id, $title, $desc, $min, $max, $type, $city]);
    
    // Notify local workers in that category (mock notification)
    jsonResponse(['success'=>true, 'message'=>'Job posted successfully!']);

  // ─── APPLY FOR JOB ────────────────────────────────────────
  case 'apply_job':
    requireRole('worker');
    $user   = currentUser();
    $job_id = (int)($_POST['job_id'] ?? 0);

    if (!$job_id) jsonResponse(['success'=>false,'message'=>'Job ID is required.'],400);

    $db = getDB();
    
    // Check if allerede applied
    $check = $db->prepare("SELECT id FROM applications WHERE job_id = ? AND worker_id = ?");
    $check->execute([$job_id, $user['id']]);
    if ($check->fetch()) jsonResponse(['success'=>false,'message'=>'You have already applied for this job.'],409);

    $stmt = $db->prepare("INSERT INTO applications (job_id, worker_id, status) VALUES (?, ?, 'pending')");
    if ($stmt->execute([$job_id, $user['id']])) {
        // Create notification for employer
        $jobQuery = $db->prepare("SELECT employer_id, title FROM jobs WHERE id = ?");
        $jobQuery->execute([$job_id]);
        $job = $jobQuery->fetch();
        if ($job) {
            createNotification($job['employer_id'], 'hiring', 'New Application!', 'A worker has applied for your job: ' . $job['title'], '/GIG_FAIR/dashboard.php#my-jobs');
        }
        jsonResponse(['success'=>true, 'message'=>'Application sent successfully!']);
    }

    jsonResponse(['success'=>false,'message'=>'Failed to apply.'],500);

  // ─── GET APPLICANTS ───────────────────────────────────────
  case 'get_applicants':
    requireRole('employer');
    $user = currentUser();
    $job_id = (int)($_GET['job_id'] ?? 0);

    if (!$job_id) jsonResponse(['success'=>false,'message'=>'Job ID is required.'],400);

    $db = getDB();
    // Verify ownership
    $stmt = $db->prepare("SELECT id FROM jobs WHERE id = ? AND employer_id = ?");
    $stmt->execute([$job_id, $user['id']]);
    if (!$stmt->fetch()) jsonResponse(['success'=>false,'message'=>'Unauthorized access.'],403);

    $stmt = $db->prepare("
      SELECT u.id, u.name, u.avatar, u.city, u.phone, a.applied_at, a.status 
      FROM applications a 
      JOIN users u ON a.worker_id = u.id 
      WHERE a.job_id = ? 
      ORDER BY a.applied_at DESC
    ");
    $stmt->execute([$job_id]);
    jsonResponse(['success'=>true, 'data'=>$stmt->fetchAll()]);

  default:
    jsonResponse(['success'=>false,'message'=>'Action not supported.'],400);
}
