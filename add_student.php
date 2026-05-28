<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate_student($_POST);

    if (!$errors) {
        try {
            $photo = handle_photo_upload($_FILES['photo'] ?? []);
            $pdo = db();
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO students (student_number, first_name, last_name, email, phone, date_of_birth, gender, course, year_level, address, photo)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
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
            ]);

            $studentId = (int) $pdo->lastInsertId();
            $gpa = save_grades($studentId, $_POST['subjects'] ?? [], $_POST['grades'] ?? []);
            save_attendance($studentId, $_POST['attendance_date'] ?? '', $_POST['attendance_status'] ?? '', $_POST['attendance_note'] ?? '');
            $pdo->commit();

            send_student_email(
                trim($_POST['email']),
                'Student profile created',
                'Hello ' . trim($_POST['first_name']) . ', your student profile has been created. Current GPA: ' . number_format($gpa, 2)
            );

            $success = 'Student added successfully. Email notification was attempted.';
            $_POST = [];
        } catch (Throwable $exception) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            $errors['general'] = 'Unable to add student: ' . $exception->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
    <h1>Add Student</h1>
    <p class="muted">Fill in the student details, optional grades, and today's attendance record.</p>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success); ?></div>
    <?php endif; ?>
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?= e($errors['general']); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="student-form" novalidate>
        <?php require __DIR__ . '/includes/student_form_fields.php'; ?>
        <button class="btn btn-primary" type="submit">Save Student</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
