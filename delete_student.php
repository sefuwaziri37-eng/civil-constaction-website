<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = db()->prepare('SELECT photo FROM students WHERE id = ?');
    $stmt->execute([$id]);
    $student = $stmt->fetch();

    $delete = db()->prepare('DELETE FROM students WHERE id = ?');
    $delete->execute([$id]);

    if (!empty($student['photo']) && file_exists(UPLOAD_DIR . $student['photo'])) {
        unlink(UPLOAD_DIR . $student['photo']);
    }
}

header('Location: view_students.php');
exit;
