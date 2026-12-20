
<?php
require_once __DIR__ . '/includes/auth.php';
ebuddy_require_role('admin');
require_once __DIR__ . '/db_connect.php';

$adminName = $_SESSION['user_name'] ?? 'Administrator';

// Dashboard statistics
function adminCount($conn, $sql) {
    $result = $conn->query($sql);

    if (!$result) {
        return 0;
    }

    $row = $result->fetch_assoc();

    return (int)($row['total'] ?? 0);
}

$totalStudents = adminCount(
    $conn,
    "SELECT COUNT(*) AS total FROM students"
);

$totalMaterials = adminCount(
    $conn,
    "SELECT COUNT(*) AS total FROM materials"
);

$totalCourses = adminCount(
    $conn,
    "SELECT COUNT(*) AS total FROM courses"
);

$totalFeedback = adminCount(
    $conn,
    "SELECT COUNT(*) AS total FROM feedback"
);

// Latest registered students
$recentStudents = $conn->query(
    "SELECT id, name, email, branch, created_at
     FROM students
     ORDER BY created_at DESC
     LIMIT 5"
);

// Latest uploaded materials
$recentMaterials = $conn->query(
    "SELECT id, title, department, type, upload_date
     FROM materials
     ORDER BY upload_date DESC
     LIMIT 5"
);

// Latest feedback
$recentFeedback = $conn->query(
    "SELECT student_name, message, submitted_at
     FROM feedback
     ORDER BY submitted_at DESC
     LIMIT 3"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | eBuddy</title>

    <link rel="stylesheet" href="css/site-theme.css">
    <link rel="stylesheet" href="css/dashboard.css">

</head>

<body>

<?php include __DIR__ . '/includes/site-header.php'; ?>

<main class="dashboard-container">

    <!-- Admin Welcome -->

    <section class="dashboard-welcome admin-welcome">

        <div class="welcome-content">

            <span class="dashboard-label">ADMINISTRATION PANEL</span>

            <h1>
                Welcome back,
                <?= ebuddy_h($adminName) ?>!
            </h1>

            <p>
                Manage your college e-library from one place.
                Monitor students, organize study materials,
                manage online courses and review student feedback.
            </p>

            <div class="welcome-details">
                <span>
                    <strong>Role:</strong> Administrator
                </span>

                <span>
                    <strong>Portal:</strong> eBuddy Management System
                </span>
            </div>

            <a href="manage_students.php" class="dashboard-primary-btn">
                Manage Students →
            </a>

        </div>

        <div class="welcome-decoration">
            <div class="decoration-circle">
                <span>⚙️</span>
            </div>

            <div class="decoration-text">
                Manage. Monitor. Improve.
            </div>
        </div>

    </section>


    <!-- Admin Statistics -->

    <section class="dashboard-section">

        <div class="section-heading">

            <div>
                <span class="dashboard-label">SYSTEM OVERVIEW</span>
                <h2>Dashboard Statistics</h2>
                <p>Monitor the overall activity of your e-library.</p>
            </div>

            <span class="admin-status">
                ● System Overview
            </span>

        </div>


        <div class="dashboard-stats">

            <div class="stat-card">

                <div class="stat-icon blue-icon">👨‍🎓</div>

                <div>
                    <p>Registered Students</p>
                    <h3><?= $totalStudents ?></h3>
                    <span>Total student accounts</span>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon green-icon">📚</div>

                <div>
                    <p>Study Materials</p>
                    <h3><?= $totalMaterials ?></h3>
                    <span>Uploaded resources</span>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon purple-icon">🎓</div>

                <div>
                    <p>Online Courses</p>
                    <h3><?= $totalCourses ?></h3>
                    <span>Available courses</span>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon orange-icon">💬</div>

                <div>
                    <p>Student Feedback</p>
                    <h3><?= $totalFeedback ?></h3>
                    <span>Total submissions</span>
                </div>

            </div>

        </div>

    </section>


    <!-- Admin Quick Actions -->

    <section class="dashboard-section">

        <div class="section-heading">

            <div>
                <span class="dashboard-label">ADMIN TOOLS</span>
                <h2>Management Centre</h2>
                <p>Quick access to important administrative operations.</p>
            </div>
            <a href="add_student_form.php" class="dashboard-heading-action">＋ Add Student</a>

        </div>


        <div class="dashboard-feature-grid">

            <a href="manage_students.php" class="feature-card">

                <div class="feature-card-icon">👨‍🎓</div>

                <h3>Manage Students</h3>

                <p>
                    View registered students,
                    add new students, edit and manage accounts.
                </p>

                <span class="feature-link">Manage Students →</span>

            </a>


            <a href="upload_material.php" class="feature-card">

                <div class="feature-card-icon">📤</div>

                <h3>Upload Materials</h3>

                <p>
                    Upload question papers,
                    lab manuals and academic study resources.
                </p>

                <span class="feature-link">Upload Material →</span>

            </a>


            <a href="manage_materials.php" class="feature-card">

                <div class="feature-card-icon">📁</div>

                <h3>Manage Materials</h3>

                <p>
                    View existing resources,
                    organize materials and remove outdated files.
                </p>

                <span class="feature-link">Manage Materials →</span>

            </a>


            <a href="manage_courses.php" class="feature-card">

                <div class="feature-card-icon">🎥</div>

                <h3>Manage Courses</h3>

                <p>
                    Add educational videos,
                    manage YouTube playlists and courses.
                </p>

                <span class="feature-link">Manage Courses →</span>

            </a>


            <a href="view_feedback.php" class="feature-card">

                <div class="feature-card-icon">💬</div>

                <h3>Student Feedback</h3>

                <p>
                    Review student suggestions,
                    messages and feedback submissions.
                </p>

                <span class="feature-link">View Feedback →</span>

            </a>


            <a href="home.php" class="feature-card">

                <div class="feature-card-icon">🌐</div>

                <h3>Visit Website</h3>

                <p>
                    Preview the public eBuddy homepage
                    and access the main website.
                </p>

                <span class="feature-link">Visit Homepage →</span>

            </a>

        </div>

    </section>


    <!-- Recent Student Registrations -->

    <section class="dashboard-section">

        <div class="section-heading recent-heading">

            <div>
                <span class="dashboard-label">STUDENT ACTIVITY</span>
                <h2>Recently Registered Students</h2>
                <p>Latest student accounts registered on eBuddy.</p>
            </div>

            <a href="manage_students.php" class="view-all-btn">
                View All Students →
            </a>

        </div>


        <div class="recent-materials-card">

            <div class="table-responsive">

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Registered On</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($recentStudents && $recentStudents->num_rows > 0): ?>

                        <?php while ($student = $recentStudents->fetch_assoc()): ?>

                            <tr>

                                <td>#<?= (int)$student['id'] ?></td>

                                <td>
                                    <strong><?= ebuddy_h($student['name']) ?></strong>
                                </td>

                                <td><?= ebuddy_h($student['email']) ?></td>

                                <td><?= ebuddy_h($student['branch']) ?></td>

                                <td><?= ebuddy_h($student['created_at']) ?></td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty-state">
                                No students have registered yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    <!-- Recent Material Uploads -->

    <section class="dashboard-section">

        <div class="section-heading recent-heading">

            <div>
                <span class="dashboard-label">LIBRARY ACTIVITY</span>
                <h2>Recently Uploaded Materials</h2>
                <p>Latest resources added to the academic library.</p>
            </div>

            <a href="manage_materials.php" class="view-all-btn">
                View All Materials →
            </a>

        </div>


        <div class="recent-materials-card">

            <div class="table-responsive">

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Material ID</th>
                            <th>Title</th>
                            <th>Department</th>
                            <th>Material Type</th>
                            <th>Upload Date</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($recentMaterials && $recentMaterials->num_rows > 0): ?>

                        <?php while ($material = $recentMaterials->fetch_assoc()): ?>

                            <tr>

                                <td>#<?= (int)$material['id'] ?></td>

                                <td>
                                    <strong><?= ebuddy_h($material['title']) ?></strong>
                                </td>

                                <td><?= ebuddy_h($material['department']) ?></td>

                                <td>
                                    <span class="table-badge">
                                        <?= ebuddy_h($material['type']) ?>
                                    </span>
                                </td>

                                <td><?= ebuddy_h($material['upload_date']) ?></td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty-state">
                                No study materials have been uploaded yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    <!-- Recent Feedback -->

    <section class="dashboard-section">

        <div class="section-heading recent-heading">

            <div>
                <span class="dashboard-label">STUDENT RESPONSES</span>
                <h2>Latest Feedback</h2>
                <p>Recent messages submitted by students.</p>
            </div>

            <a href="view_feedback.php" class="view-all-btn">
                View All Feedback →
            </a>

        </div>


        <div class="feedback-grid">

            <?php if ($recentFeedback && $recentFeedback->num_rows > 0): ?>

                <?php while ($feedback = $recentFeedback->fetch_assoc()): ?>

                    <div class="feedback-card">

                        <div class="feedback-card-header">

                            <span class="feedback-avatar">💬</span>

                            <div>
                                <h3><?= ebuddy_h($feedback['student_name']) ?></h3>

                                <small>
                                    <?= ebuddy_h($feedback['submitted_at']) ?>
                                </small>
                            </div>

                        </div>

                        <p>
                            <?= nl2br(ebuddy_h($feedback['message'])) ?>
                        </p>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-feedback">
                    No student feedback has been submitted yet.
                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- Admin Footer Banner -->

    <section class="learning-banner admin-banner">

        <div>
            <span>EBUDDY MANAGEMENT SYSTEM</span>
            <h2>Keep Your Digital Library Organized!</h2>
            <p>
                Provide students with reliable,
                accessible and organized academic resources.
            </p>
        </div>

        <a href="manage_materials.php" class="banner-btn">
            Manage Library →
        </a>

    </section>

</main>

<?php include __DIR__ . '/includes/site-footer.php'; ?>

<script src="js/dashboard.js"></script>

</body>
</html>
