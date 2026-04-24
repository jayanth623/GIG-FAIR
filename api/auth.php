<?php
require_once __DIR__ . '/../includes/config.php';
startSession();
setCorsHeaders();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

  // ─── REGISTER ────────────────────────────────────────────
  case 'register':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false,'message'=>'Method not allowed'],405);
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'worker';
    $phone    = trim($_POST['phone'] ?? '');
    $city     = trim($_POST['city'] ?? '');

    if (!$name || !$email || !$password) jsonResponse(['success'=>false,'message'=>'Name, email, and password are required.'],400);
    if (!validateEmail($email))          jsonResponse(['success'=>false,'message'=>'Invalid email address.'],400);
    if (strlen($password) < 6)           jsonResponse(['success'=>false,'message'=>'Password must be at least 6 characters.'],400);
    if (!in_array($role,['worker','employer'])) $role = 'worker';

    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) jsonResponse(['success'=>false,'message'=>'An account with this email already exists.'],409);

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost'=>12]);
    $stmt = $db->prepare("INSERT INTO users (name,email,password,role,phone,city) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$name,$email,$hash,$role,$phone,$city]);
    $userId = $db->lastInsertId();

    if ($role === 'worker') {
      $category = sanitize($_POST['category'] ?? 'Other');
      $stmt = $db->prepare("INSERT INTO worker_profiles (user_id,category,experience_yrs,availability) VALUES (?,?,0,'available')");
      $stmt->execute([$userId,$category]);
    }

    $_SESSION['user_id']    = $userId;
    $_SESSION['user_name']  = $name;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role']  = $role;
    $_SESSION['user_avatar']= null;

    createNotification($userId,'system','Welcome to Gig-Fair! 🎉','Your account has been created. Complete your profile to get started.', '/GIG_FAIR/dashboard.php');
    jsonResponse(['success'=>true,'message'=>'Account created!','redirect'=>'/GIG_FAIR/dashboard.php','role'=>$role]);

  // ─── LOGIN ────────────────────────────────────────────────
  case 'login':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false,'message'=>'Method not allowed'],405);
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$email || !$password) jsonResponse(['success'=>false,'message'=>'Email and password required.'],400);

    $db = getDB();
    $stmt = $db->prepare("SELECT id,name,email,password,role,avatar,is_active FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
      jsonResponse(['success'=>false,'message'=>'Invalid email or password.'],401);
    }
    if (!$user['is_active']) jsonResponse(['success'=>false,'message'=>'Your account has been suspended.'],403);

    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
    $_SESSION['user_avatar']= $user['avatar'];

    jsonResponse(['success'=>true,'message'=>'Welcome back, '.$user['name'].'!','redirect'=>'/GIG_FAIR/dashboard.php','role'=>$user['role']]);

  // ─── UPDATE PROFILE ─────────────────────────────────────
  case 'update_profile':
    requireLogin();
    $userId = $_SESSION['user_id'];
    $name   = trim($_POST['name'] ?? '');
    $city   = trim($_POST['city'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');
    $bio    = trim($_POST['bio'] ?? '');
    $comp   = trim($_POST['company_name'] ?? '');
    $addr   = trim($_POST['address'] ?? '');
    $exp    = (int)($_POST['experience_yrs'] ?? 0);
    $daily  = (float)($_POST['daily_rate'] ?? 0);
    $monthly= (float)($_POST['monthly_rate'] ?? 0);
    
    if (!$name) jsonResponse(['success' => false, 'message' => 'Name is required.'], 400);

    $db = getDB();
    $db->beginTransaction();

    try {
        // Current avatar info
        $stmt_cur = $db->prepare("SELECT avatar, role FROM users WHERE id=?");
        $stmt_cur->execute([$userId]);
        $curr = $stmt_cur->fetch();

        // Handle Avatar Upload
        $avatarName = $curr['avatar'];
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            $fileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], UPLOAD_PATH . 'profiles/' . $fileName)) {
                $avatarName = 'profiles/' . $fileName;
            }
        }

        // Update main user table
        $stmt = $db->prepare("UPDATE users SET name = ?, city = ?, phone = ?, avatar = ?, company_name = ?, address = ?, bio = ? WHERE id = ?");
        $stmt->execute([$name, $city, $phone, $avatarName, $comp, $addr, $bio, $userId]);

        // Update worker profile if role is worker
        if ($curr['role'] === 'worker') {
            $stmt = $db->prepare("UPDATE worker_profiles SET experience_yrs = ?, daily_rate = ?, monthly_rate = ? WHERE user_id = ?");
            $stmt->execute([$exp, $daily, $monthly, $userId]);
        }

        $db->commit();
        
        // Update session data
        $_SESSION['user_name']   = $name;
        $_SESSION['user_avatar'] = $avatarName;

        jsonResponse(['success' => true, 'message' => 'Profile updated successfully!']);

    } catch (Exception $e) {
        $db->rollBack();
        jsonResponse(['success' => false, 'message' => 'Update failed: ' . $e->getMessage()], 500);
    }

  // ─── LOGOUT ──────────────────────────────────────────────
  case 'logout':
    session_destroy();
    header('Location: /GIG_FAIR/index.php');
    exit;

  default:
    jsonResponse(['success'=>false,'message'=>'Unknown action.'],400);
}
