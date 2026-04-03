<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../config/config.php';

if (isLoggedIn()) {
    header("Location: /pages/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name']),
        'matric_number' => trim($_POST['matric_number']),
        'gender' => trim($_POST['gender']),
        'level' => trim($_POST['level'])
    ];
    
    // Check if matric number already exists just in case
    $check = supabase_request("students?matric_number=eq.{$data['matric_number']}&select=id");
    if (isset($check['data'][0])) {
        $error = "This matriculation number is already registered. Please log in.";
    } else {
        $res = supabase_request('students', 'POST', $data);
        if ($res['status'] >= 200 && $res['status'] < 300) {
            // Auto login after successful registration
            $_SESSION['student_logged_in'] = true;
            // The REST POST returns the created object if Prefer: return=representation is set
            // Let's refetch to be absolutely safe, or just use what we posted+assumed id.
            $fresh = supabase_request("students?matric_number=eq.{$data['matric_number']}&select=*");
            $_SESSION['student_data'] = $fresh['data'][0];
            
            header("Location: /pages/dashboard.php");
            exit();
        } else {
            $error = "Failed to register account. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Hostel Portal</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card" style="padding: 32px;">
            <div class="login-header" style="margin-bottom: 24px;">
                <h2>Create Account</h2>
                <p>Register to apply for a hostel room.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form action="/auth/register.php" method="POST" class="form-group">
                <div class="input-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required placeholder="John Doe">
                </div>

                <div class="input-group">
                    <label for="matric_number">Matriculation Number</label>
                    <input type="text" id="matric_number" name="matric_number" required placeholder="CSC/2020/001">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="input-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    
                    <div class="input-group">
                        <label for="level">Level</label>
                        <select id="level" name="level" required>
                            <option value="100 Level">100</option>
                            <option value="200 Level">200</option>
                            <option value="300 Level">300</option>
                            <option value="400 Level">400</option>
                            <option value="500 Level">500</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 10px;">Register & Enter Portal</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px; font-size: 14px; color: var(--text-muted);">
                Already have an account? <a href="/auth/login.php" style="color: var(--accent-color); font-weight: 500;">Sign In</a>
            </p>
        </div>
    </div>
</body>
</html>
