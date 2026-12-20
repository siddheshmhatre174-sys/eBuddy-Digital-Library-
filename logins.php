<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db_connect.php';

if (ebuddy_current_role() === 'admin') ebuddy_redirect('admin_dashboard.php');
if (ebuddy_current_role() === 'student') ebuddy_redirect('student_dashboard.php');

$error = '';
$success = '';
if (!empty($_SESSION['auth_error'])) { $error = $_SESSION['auth_error']; unset($_SESSION['auth_error']); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['form_action'] ?? 'login';
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($action === 'signup') {
        $name = trim($_POST['name'] ?? '');
        $branch = trim($_POST['branch'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $email === 'admin@example.com' || strlen($password) < 8 || $branch === '') {
            $error = 'Enter valid details. Student passwords must contain at least 8 characters, and the administrator email is reserved.';
        } else {
            $check = $conn->prepare('SELECT id FROM students WHERE email = ?');
            $check->bind_param('s', $email);
            $check->execute();
            $exists = $check->get_result()->fetch_assoc();
            $check->close();
            if ($exists) {
                $error = 'An account with this email already exists. Please log in.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO students (name, email, password, branch) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('ssss', $name, $email, $hash, $branch);
                if ($stmt->execute()) {
                    session_regenerate_id(true);
                    $_SESSION['user_role'] = 'student';
                    $_SESSION['user_id'] = (int)$stmt->insert_id;
                    $_SESSION['student_id'] = (int)$stmt->insert_id;
                    $_SESSION['student_email'] = $email;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_name'] = $name;
                    $stmt->close();
                    ebuddy_redirect('student_dashboard.php');
                }
                $error = 'Unable to create the account. Please try again.';
                $stmt->close();
            }
        }
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $error = 'Enter your email address and password.';
        } else {
            // Admin accounts are checked first; the seeded admin is admin@example.com / admin.
            $stmt = $conn->prepare('SELECT id, name, email, password FROM admin WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $admin = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_role'] = 'admin';
                $_SESSION['user_id'] = (int)$admin['id'];
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['user_email'] = $admin['email'];
                $_SESSION['user_name'] = $admin['name'];
                ebuddy_redirect('admin_dashboard.php');
            }

            $stmt = $conn->prepare('SELECT id, name, email, password, branch FROM students WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $student = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($student && (password_verify($password, $student['password']) || hash_equals(strtolower((string)$student['password']), md5($password)))) {
                if (hash_equals(strtolower((string)$student['password']), md5($password))) {
                    $upgradedHash = password_hash($password, PASSWORD_DEFAULT);
                    $upgrade = $conn->prepare('UPDATE students SET password = ? WHERE id = ?');
                    $upgrade->bind_param('si', $upgradedHash, $student['id']);
                    $upgrade->execute();
                    $upgrade->close();
                }
                session_regenerate_id(true);
                $_SESSION['user_role'] = 'student';
                $_SESSION['user_id'] = (int)$student['id'];
                $_SESSION['student_id'] = (int)$student['id'];
                $_SESSION['student_email'] = $student['email'];
                $_SESSION['user_email'] = $student['email'];
                $_SESSION['user_name'] = $student['name'];
                ebuddy_redirect('student_dashboard.php');
            }
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login / Sign Up | eBuddy</title>
<link rel="stylesheet" href="css/site-theme.css"><link rel="stylesheet" href="css/forms.css">
</head><body>
<?php include __DIR__ . '/includes/site-header.php'; ?>
<main class="auth-page"><section class="auth-card">
  <div class="auth-heading"><span class="auth-mark" aria-hidden="true">✦</span><h1>Welcome to eBuddy</h1><p>Sign in to access your college learning resources.</p></div>
  <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= ebuddy_h($error) ?></div><?php endif; ?>
  <div class="auth-tabs"><button type="button" class="auth-tab active" data-panel="login-panel">Login</button></div>
  <div id="login-panel" class="auth-panel">
    <form method="post" action="logins.php" class="standard-form">
      <input type="hidden" name="form_action" value="login">
      <label for="login-email">Email address</label><input id="login-email" type="email" name="email" autocomplete="username" placeholder="name@example.com" required>
      <label for="login-password">Password</label><input id="login-password" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
      <button type="submit" class="form-submit">Login</button>
    </form>
    <p class="auth-note">Student? New to eBuddy? Select <button type="button" class="text-button" data-switch="signup-panel">Sign Up</button> to create an account.</p>
  </div>
  <div id="signup-panel" class="auth-panel" hidden>
    <form method="post" action="logins.php" class="standard-form">
      <input type="hidden" name="form_action" value="signup">
      <label for="signup-name">Full name</label><input id="signup-name" type="text" name="name" autocomplete="name" required>
      <label for="signup-email">Email address</label><input id="signup-email" type="email" name="email" autocomplete="email" required>
      <label for="signup-password">Password</label><input id="signup-password" type="password" name="password" minlength="8" autocomplete="new-password" required><small>Use at least 8 characters.</small>
      <label for="signup-branch">Department</label><select id="signup-branch" name="branch" required>
        <option value="">Select department</option><option>Information Technology</option><option>Computer Engineering</option><option>Mechanical Engineering</option><option>Electrical Engineering</option><option>Civil Engineering</option>
      </select>
      <button type="submit" class="form-submit">Create Student Account</button>
    </form>
    <p class="auth-note">Already registered? <button type="button" class="text-button" data-switch="login-panel">Login</button>.</p>
  </div>
  <p class="auth-footnote">Administrator access uses the administrator email and password configured for this installation.</p>
</section></main>
<?php include __DIR__ . '/includes/site-footer.php'; ?>
<script src="js/auth-forms.js" defer></script>
</body></html>
