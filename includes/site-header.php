<?php
require_once __DIR__ . '/auth.php';
$role = ebuddy_current_role();
$displayName = $_SESSION['user_name'] ?? '';
?>
<header class="site-header">
  <a class="site-brand" href="home.php" aria-label="eBuddy home">
    <img class="brand-mark" src="assets/ebuddy-logo.svg" alt="" width="40" height="40">
    <span class="website-name">eBuddy</span>
  </a>
  <button class="site-menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"><span></span><span></span><span></span></button>
  <nav class="site-navigation" aria-label="Main navigation">
    <?php if ($role === 'admin'): ?>
      <a href="admin_dashboard.php">Dashboard</a><a href="manage_students.php">Manage Students</a><a href="manage_materials.php">Study Materials</a><a href="upload_material.php">Upload Material</a><a href="manage_courses.php">Courses</a><a href="view_feedback.php">Feedback</a><a class="site-nav-action" href="logout.php">Logout</a>
    <?php elseif ($role === 'student'): ?>
      <a href="student_dashboard.php">Dashboard</a><a href="my_account.php">My Account</a><a href="browse_materials.php">Study Materials</a><a href="browse_courses.php">Courses</a><a href="feedback.php">Feedback</a><a class="site-nav-action" href="logout.php">Logout</a>
    <?php else: ?>
      <a href="home.php">Home</a><a href="home.php#about">About</a><a href="home.php#features">Features</a><a href="home.php#contact">Contact</a><a class="site-nav-action" href="logins.php">Login / Sign Up</a>
    <?php endif; ?>
  </nav>
</header>
