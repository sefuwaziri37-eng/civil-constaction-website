<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$search = trim($_GET['search'] ?? '');
$message = '';

if (isset($_GET['report'])) {
    $studentId = (int) $_GET['report'];
    $studentStmt = db()->prepare('SELECT * FROM students WHERE id = ?');
    $studentStmt->execute([$studentId]);
    $student = $studentStmt->fetch();

    if ($student) {
        $gradesStmt = db()->prepare('SELECT subject, grade FROM grades WHERE student_id = ? ORDER BY subject');
        $gradesStmt->execute([$studentId]);
        $attendanceStmt = db()->prepare('SELECT attendance_date, status, note FROM attendance WHERE student_id = ? ORDER BY attendance_date DESC LIMIT 20');
        $attendanceStmt->execute([$studentId]);
        $reportPath = generate_student_pdf($student, $gradesStmt->fetchAll(), $attendanceStmt->fetchAll());
        $message = 'PDF report generated: <a href="' . e($reportPath) . '" target="_blank">Download report</a>';
    }
}

if ($search !== '') {
    $stmt = db()->prepare(
        'SELECT * FROM students
         WHERE student_number LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR course LIKE ?
         ORDER BY created_at DESC'
    );
    $term = '%' . $search . '%';
    $stmt->execute([$term, $term, $term, $term, $term]);
} else {
    $stmt = db()->query('SELECT * FROM students ORDER BY created_at DESC');
}

$students = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="panel">
    <div class="panel-heading stackable">
        <div>
            <h1>Students</h1>
            <p class="muted">Search, edit, delete, and generate PDF reports.</p>
        </div>
        <a href="add_student.php" class="btn btn-primary">Add Student</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message; ?></div>
    <?php endif; ?>

    <form method="get" class="search-form">
        <input type="search" name="search" placeholder="Search by name, number, email, or course" value="<?= e($search); ?>">
        <button type="submit" class="btn btn-secondary">Search</button>
        <a href="view_students.php" class="btn btn-light-alt">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Student</th>
                    <th>Contact</th>
                    <th>Course</th>
                    <th>GPA</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$students): ?>
                    <tr><td colspan="6" class="empty">No students found.</td></tr>
                <?php endif; ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td>
                            <?php if ($student['photo']): ?>
                                <img class="avatar" src="<?= e(UPLOAD_URL . $student['photo']); ?>" alt="Student photo">
                            <?php else: ?>
                                <span class="avatar placeholder">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= e($student['first_name'] . ' ' . $student['last_name']); ?></strong><br>
                            <span><?= e($student['student_number']); ?></span>
                        </td>
                        <td><?= e($student['email']); ?><br><span><?= e($student['phone']); ?></span></td>
                        <td><?= e($student['course']); ?>, Year <?= (int) $student['year_level']; ?></td>
                        <td><?= number_format((float) $student['gpa'], 2); ?></td>
                        <td class="actions">
                            <a href="edit_student.php?id=<?= (int) $student['id']; ?>">Edit</a>
                            <a href="view_students.php?report=<?= (int) $student['id']; ?>">PDF</a>
                            <a class="danger" href="delete_student.php?id=<?= (int) $student['id']; ?>" onclick="return confirm('Delete this student?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
