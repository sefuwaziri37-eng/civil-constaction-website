<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$pdo = db();
$totalStudents = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$averageGpa = (float) $pdo->query('SELECT COALESCE(AVG(gpa), 0) FROM students')->fetchColumn();
$attendanceStmt = $pdo->query('SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE()');
$todayAttendance = (int) $attendanceStmt->fetchColumn();
$recentStudents = $pdo->query('SELECT id, first_name, last_name, course, gpa, created_at FROM students ORDER BY created_at DESC LIMIT 5')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <p class="eyebrow">Welcome, <?= e($_SESSION['admin_name'] ?? 'Admin'); ?></p>
        <h1>Student Management Dashboard</h1>
        <p>Track students, grades, attendance, PDF reports, and notifications with beginner-friendly PHP code.</p>
    </div>
    <a href="add_student.php" class="btn btn-light">Add New Student</a>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Total Students</span>
        <strong><?= $totalStudents; ?></strong>
    </article>
    <article class="stat-card">
        <span>Average GPA</span>
        <strong><?= number_format($averageGpa, 2); ?></strong>
    </article>
    <article class="stat-card">
        <span>Today's Attendance Records</span>
        <strong><?= $todayAttendance; ?></strong>
    </article>
</section>

<section class="panel">
    <div class="panel-heading">
        <h2>Recently Added Students</h2>
        <a href="view_students.php">View all</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Course</th>
                    <th>GPA</th>
                    <th>Date Added</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$recentStudents): ?>
                    <tr><td colspan="4" class="empty">No students yet. Add your first student.</td></tr>
                <?php endif; ?>
                <?php foreach ($recentStudents as $student): ?>
                    <tr>
                        <td><?= e($student['first_name'] . ' ' . $student['last_name']); ?></td>
                        <td><?= e($student['course']); ?></td>
                        <td><?= number_format((float) $student['gpa'], 2); ?></td>
                        <td><?= e(date('M d, Y', strtotime($student['created_at']))); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
