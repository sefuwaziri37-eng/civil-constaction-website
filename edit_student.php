<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: view_students.php');
    exit;
}

$gradesStmt = db()->prepare('SELECT subject, grade FROM grades WHERE student_id = ? ORDER BY id LIMIT 3');
$gradesStmt->execute([$id]);
$grades = $gradesStmt->fetchAll();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate_student($_POST);

    if (!$errors) {
        try {
            $photo = handle_photo_upload($_FILES['photo'] ?? [], $student['photo']);
            $pdo = db();
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'UPDATE students
                 SET student_number = ?, first_name = ?, last_name = ?, email = ?, phone = ?, date_of_birth = ?, gender = ?, course = ?, year_level = ?, address = ?, photo = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                trim($_POST['student_number']),
                trim($_POST['first_name']),
                trim($_POST['last_name']),
                trim($_POST['email']),
                trim($_POST['phone']),
                $_POST['date_of_birth'],
                $_POST['gender'],
                trim($_POST['course']),
                (int) $_POST['year_level'],
                trim($_POST['address']),
                $photo,
                $id,
            ]);

            $gpa = save_grades($id, $_POST['subjects'] ?? [], $_POST['grades'] ?? []);
            save_attendance($id, $_POST['attendance_date'] ?? '', $_POST['attendance_status'] ?? '', $_POST['attendance_note'] ?? '');
            $pdo->commit();

            send_student_email(
                trim($_POST['email']),
                'Student profile updated',
                'Hello ' . trim($_POST['first_name']) . ', your student profile was updated. Current GPA: ' . number_format($gpa, 2)
            );

            $success = 'Student updated successfully. Email notification was attempted.';
            $stmt = db()->prepare('SELECT * FROM students WHERE id = ?');
            $stmt->execute([$id]);
            $student = $stmt->fetch();
            $gradesStmt->execute([$id]);
            $grades = $gradesStmt->fetchAll();
        } catch (Throwable $exception) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            $errors['general'] = 'Unable to update student: ' . $exception->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
    <h1>Edit Student</h1>
    <p class="muted">Update personal details, grades, and attendance.</p>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success); ?></div>
    <?php endif; ?>
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?= e($errors['general']); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="student-form" novalidate>
        <?php require __DIR__ . '/includes/student_form_fields.php'; ?>
        <button class="btn btn-primary" type="submit">Update Student</button>
        <a class="btn btn-light-alt" href="view_students.php">Back</a>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
