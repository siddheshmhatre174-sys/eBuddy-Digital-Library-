
<?php
require_once __DIR__ . '/includes/auth.php';
ebuddy_require_role('student');
require_once __DIR__ . '/db_connect.php';

$studentId = (int)($_SESSION['student_id'] ?? 0);
$studentName = $_SESSION['user_name'] ?? 'Student';

// Fetch student information
$stmt = $conn->prepare("SELECT name, email, branch FROM students WHERE id = ?");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    ebuddy_redirect('logout.php');
}

$studentName = $student['name'];
$branch = $student['branch'];

// Helper function for dashboard counts
function studentCount($conn, $sql, $branch = null) {
    if ($branch !== null) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $branch);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        $result = $conn->query($sql)->fetch_assoc();
    }

    return (int)($result['total'] ?? 0);
}

// Dashboard statistics
$totalMaterials = studentCount(
    $conn,
    "SELECT COUNT(*) AS total FROM materials"
);

$totalCourses = studentCount(
    $conn,
    "SELECT COUNT(*) AS total FROM courses WHERE branch = ?",
    $branch
);

$totalBranchMaterials = studentCount(
    $conn,
    "SELECT COUNT(*) AS total FROM materials WHERE department = ?",
    $branch
);

// Recently uploaded materials
$stmt = $conn->prepare(
    "SELECT title, subject, type, department, upload_date, file_path
     FROM materials
     ORDER BY upload_date DESC
     LIMIT 5"
);
$stmt->execute();
$recentMaterials = $stmt->get_result();
$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | eBuddy</title>

    <link rel="stylesheet" href="css/site-theme.css">
    <link rel="stylesheet" href="css/dashboard.css">

</head>

<body>

<?php include __DIR__ . '/includes/site-header.php'; ?>

<main class="dashboard-container">

    <!-- Welcome Section -->

    <section class="dashboard-welcome student-welcome">

        <div class="welcome-content">

            <span class="dashboard-label">STUDENT PORTAL</span>

            <h1>
                Welcome back,
                <?= ebuddy_h($studentName) ?>!
            </h1>

            <p>
                Your learning journey starts here.
                Explore study materials, access academic courses
                and stay prepared for your examinations.
            </p>

            <div class="welcome-details">

                <span>
                    <strong>Department:</strong>
                    <?= ebuddy_h($branch) ?>
                </span>

                <span>
                    <strong>Email:</strong>
                    <?= ebuddy_h($student['email']) ?>
                </span>

            </div>

            <a href="browse_materials.php" class="dashboard-primary-btn">
                Explore Study Materials →
            </a>

        </div>

        <div class="welcome-decoration">
            <div class="decoration-circle">
                <span>📚</span>
            </div>
            <div class="decoration-text">
                Learn. Explore. Achieve.
            </div>
        </div>

    </section>


    <!-- Statistics -->

    <section class="dashboard-section">

        <div class="section-heading">
            <div>
                <span class="dashboard-label">YOUR LEARNING SPACE</span>
                <h2>Library Overview</h2>
                <p>Explore the academic resources available to you.</p>
            </div>
        </div>

        <div class="dashboard-stats">

            <div class="stat-card">
                <div class="stat-icon blue-icon">📄</div>

                <div>
                    <p>Total Study Materials</p>
                    <h3><?= $totalMaterials ?></h3>
                    <span>Available in library</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple-icon">🎓</div>

                <div>
                    <p>Available Courses</p>
                    <h3><?= $totalCourses ?></h3>
                    <span>For your department</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green-icon">📚</div>

                <div>
                    <p>Department Materials</p>
                    <h3><?= $totalBranchMaterials ?></h3>
                    <span>Resources for your branch</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange-icon">👤</div>

                <div>
                    <p>Account Status</p>
                    <h3 class="status-active">Active</h3>
                    <span>Student account</span>
                </div>
            </div>

        </div>

    </section>


    <!-- Quick Access -->

    <section class="dashboard-section">

        <div class="section-heading">
            <div>
                <span class="dashboard-label">QUICK ACCESS</span>
                <h2>Explore Your Library</h2>
                <p>Everything you need for your academic preparation.</p>
            </div>
        </div>

        <div class="dashboard-feature-grid">

            <a href="browse_materials.php" class="feature-card">

                <div class="feature-card-icon">📄</div>

                <h3>Study Materials</h3>

                <p>
                    Access previous year question papers,
                    lab manuals and academic notes.
                </p>

                <span class="feature-link">Browse Materials →</span>

            </a>


            <a href="browse_courses.php" class="feature-card">

                <div class="feature-card-icon">🎥</div>

                <h3>Online Courses</h3>

                <p>
                    Explore educational videos and
                    department-wise learning playlists.
                </p>

                <span class="feature-link">Explore Courses →</span>

            </a>


            <a href="my_account.php" class="feature-card">

                <div class="feature-card-icon">👤</div>

                <h3>My Account</h3>

                <p>
                    View your student information,
                    department and account details.
                </p>

                <span class="feature-link">View Profile →</span>

            </a>


            <a href="feedback.php" class="feature-card">

                <div class="feature-card-icon">💬</div>

                <h3>Feedback</h3>

                <p>
                    Share your suggestions and help
                    us improve the eBuddy platform.
                </p>

                <span class="feature-link">Give Feedback →</span>

            </a>

        </div>

    </section>


    <!-- Recent Materials -->

    <section class="dashboard-section">

        <div class="section-heading recent-heading">

            <div>
                <span class="dashboard-label">LATEST UPDATES</span>
                <h2>Recently Uploaded Materials</h2>
                <p>Discover the latest academic resources.</p>
            </div>

            <a href="browse_materials.php" class="view-all-btn">
                View All Materials →
            </a>

        </div>


        <div class="recent-materials-card">

            <div class="table-responsive">

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Material</th>
                            <th>Subject</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Uploaded</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($recentMaterials->num_rows > 0): ?>

                        <?php while ($material = $recentMaterials->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <div class="material-name">
                                        <span class="material-file-icon">📄</span>
                                        <?= ebuddy_h($material['title']) ?>
                                    </div>
                                </td>

                                <td><?= ebuddy_h($material['subject']) ?></td>

                                <td><?= ebuddy_h($material['department']) ?></td>

                                <td>
                                    <span class="table-badge">
                                        <?= ebuddy_h($material['type']) ?>
                                    </span>
                                </td>

                                <td><?= ebuddy_h($material['upload_date']) ?></td>

                                <td>
                                    <a class="table-action"
                                       href="<?= ebuddy_h($material['file_path']) ?>"
                                       target="_blank"
                                       rel="noopener">
                                        View PDF
                                    </a>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-state">
                                No study materials have been uploaded yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    <!-- Learning Message -->

    <section class="learning-banner">

        <div>
            <span>YOUR SUCCESS STARTS WITH LEARNING</span>
            <h2>Keep Learning, Keep Growing!</h2>
            <p>
                Make the most of your academic resources
                and stay one step ahead.
            </p>
        </div>

        <a href="browse_courses.php" class="banner-btn">
            Start Learning →
        </a>

    </section>

</main>

<?php include __DIR__ . '/includes/site-footer.php'; ?>

<script src="js/dashboard.js"></script>

</body>
</html>
