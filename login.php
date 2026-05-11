<?php
// login.php — Authentication Gateway
require_once 'Database.php';
$db = new Database();

session_start();

$secret_key = 'ivor_secret_key';

// Auto-Login Logic via Cookie
if (!isset($_SESSION['role']) && isset($_COOKIE['remember_me'])) {
    $cookieParts = explode(':', $_COOKIE['remember_me']);
    if (count($cookieParts) === 2) {
        $cookieUser = $cookieParts[0];
        $cookieHash = $cookieParts[1];
        
        if (md5($cookieUser . $secret_key) === $cookieHash) {
            $sql = "SELECT account_id, role, reference_id FROM user_accounts WHERE username = ?";
            $stmt = $db->executeQuery($sql, [$cookieUser]);
            if ($stmt) {
                $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
                if ($user) {
                    $_SESSION['account_id']   = $user['account_id'];
                    $_SESSION['username']     = $cookieUser;
                    $_SESSION['role']         = $user['role'];
                    $_SESSION['reference_id'] = $user['reference_id'];
                    
                    if ($user['role'] === 'admin') header('Location: index.php');
                    else header('Location: patient_portal.php');
                    exit();
                }
            }
        }
    }
}

// Redirect if already logged in
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') header('Location: index.php');
    else header('Location: patient_portal.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $sql = "SELECT account_id, password_hash, role, reference_id FROM user_accounts WHERE username = ?";
        $stmt = $db->executeQuery($sql, [$username]);
        
        if ($stmt) {
            $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Login Success
                $_SESSION['account_id']   = $user['account_id'];
                $_SESSION['username']     = $username;
                $_SESSION['role']         = $user['role'];
                $_SESSION['reference_id'] = $user['reference_id'];
                
                // Remember Me cookie creation
                if (isset($_POST['remember'])) {
                    $hash = md5($username . $secret_key);
                    $cookieValue = $username . ':' . $hash;
                    setcookie('remember_me', $cookieValue, time() + (86400 * 30), "/"); // 30 days
                }
                
                // Role-based redirection
                if ($user['role'] === 'admin') {
                    header('Location: index.php');
                } else {
                    header('Location: patient_portal.php');
                }
                exit();
            } else {
                $error = 'Invalid credentials. Please check your username and password.';
            }
        } else {
            $error = 'An error occurred during authentication.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Ivor Paine Memorial Hospital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at center, #f8f9fa 0%, #e9ecef 100%);
            margin: 0;
            padding: 0;
        }
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 2rem;
            animation: pageEnter 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .login-card {
            background: white;
            padding: 3rem 2.5rem;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            text-align: center;
            border: 1px solid rgba(128, 0, 0, 0.05);
        }
        .login-logo {
            margin-bottom: 2rem;
        }
        .login-logo i {
            font-size: 3rem;
            color: var(--primary-main);
            filter: drop-shadow(0 4px 10px rgba(128, 0, 0, 0.2));
        }
        .login-card h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }
        .login-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 2.5rem;
        }
        .form-group {
            text-align: left;
            margin-bottom: 1.5rem;
        }
        .form-group label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 0.6rem;
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.9rem;
            transition: color 0.2s ease;
        }
        .input-icon input {
            padding-left: 2.8rem;
            background: #f8f9fa;
            border-color: #e9ecef;
        }
        .input-icon input:focus + i {
            color: var(--primary-main);
        }
        .btn-login {
            width: 100%;
            justify-content: center;
            padding: 1rem;
            font-size: 1rem;
            margin-top: 1rem;
            box-shadow: 0 10px 20px rgba(128, 0, 0, 0.2);
        }
        .error-toast {
            background: #ffebee;
            color: #c62828;
            padding: 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-left: 4px solid #d32f2f;
            text-align: left;
        }
    </style>
</head>
<body class="main-wrapper" style="margin-left: 0; padding: 0;">

    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <i class="fa-solid fa-house-medical-circle-check"></i>
            </div>
            <h2>Clinical Gateway</h2>
            <p>Admin & Patient Terminal Login</p>

            <?php if ($error): ?>
                <div class="error-toast">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'unauthorized'): ?>
                <div class="error-toast" style="background: #fff3e0; color: #e65100; border-left-color: #ef6c00;">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Please log in to access this area.</span>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" autocomplete="off">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-icon">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="username" name="username" placeholder="Enter username" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-icon">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem;">
                    <input type="checkbox" id="remember" name="remember" style="width: auto; accent-color: var(--primary-main); cursor: pointer;">
                    <label for="remember" style="margin: 0; text-transform: none; font-size: 0.85rem; cursor: pointer;">Keep me logged in</label>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    Sign In <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div style="margin-top: 2rem; font-size: 0.75rem; color: var(--text-muted); opacity: 0.6;">
                Ivor Paine Memorial Hospital v2.0<br>
                Secure Environment System
            </div>
        </div>
    </div>

</body>
</html>
