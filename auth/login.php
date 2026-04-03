<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../config/config.php';

if (isLoggedIn()) {
    header("Location: /pages/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_number = trim($_POST['matric_number'] ?? '');
    
    // Look up student by matric number
    $res = supabase_request("students?matric_number=eq.{$matric_number}&select=*");
    
    if ($res['status'] >= 200 && $res['status'] < 300 && isset($res['data'][0])) {
        $_SESSION['student_logged_in'] = true;
        // Store student object in session for quick access
        $_SESSION['student_data'] = $res['data'][0];
        header("Location: /pages/dashboard.php");
        exit();
    } else {
        $error = "Matriculation number not found. Please register an account.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Hostel Portal</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Room Allocation Portal</h2>
                <p>Sign in using your matriculation number.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form action="/auth/login.php" method="POST" class="form-group">
                <div class="input-group">
                    <label for="matric_number">Matriculation Number</label>
                    <input type="text" id="matric_number" name="matric_number" required autocomplete="off" placeholder="e.g. CSC/2020/001">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Access Portal</button>
            </form>
            
            <p style="text-align: center; margin-top: 24px; font-size: 14px; color: var(--text-muted);">
                Don't have an account? <a href="/auth/register.php" style="color: var(--accent-color); font-weight: 500;">Register Here</a>
            </p>
        </div>
    </div>
</body>
</html>
