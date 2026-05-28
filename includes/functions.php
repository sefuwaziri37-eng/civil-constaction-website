<?php
/**
 * Reusable application functions for validation, uploads, GPA, reports, and emails.
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function validate_student(array $data): array
{
    $errors = [];
    $required = ['student_number', 'first_name', 'last_name', 'email', 'phone', 'date_of_birth', 'gender', 'course', 'year_level', 'address'];

    foreach ($required as $field) {
        if (empty(trim((string) ($data[$field] ?? '')))) {
            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        }
    }

    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    $year = (int) ($data['year_level'] ?? 0);
    if ($year < 1 || $year > 6) {
        $errors['year_level'] = 'Year level must be between 1 and 6.';
    }

    return $errors;
}

function handle_photo_upload(array $file, ?string $existingPhoto = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $existingPhoto;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Photo upload failed. Please try again.');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Photo must be smaller than 2 MB.');
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG, and WEBP photos are allowed.');
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $filename = uniqid('student_', true) . '.' . $allowed[$mime];
    $destination = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Unable to save uploaded photo.');
    }

    if ($existingPhoto && file_exists(UPLOAD_DIR . $existingPhoto)) {
        unlink(UPLOAD_DIR . $existingPhoto);
    }

    return $filename;
}

function calculate_gpa(array $grades): float
{
    $validGrades = array_filter(array_map('floatval', $grades), static fn(float $grade): bool => $grade >= 0 && $grade <= 100);

    if (count($validGrades) === 0) {
        return 0.00;
    }

    $average = array_sum($validGrades) / count($validGrades);

    // Simple 4.0 scale conversion for beginners.
    if ($average >= 90) {
        return 4.00;
    }
    if ($average >= 80) {
        return 3.00;
    }
    if ($average >= 70) {
        return 2.00;
    }
    if ($average >= 60) {
        return 1.00;
    }

    return 0.00;
}

function save_grades(int $studentId, array $subjects, array $grades): float
{
    $pdo = db();
    $pdo->prepare('DELETE FROM grades WHERE student_id = ?')->execute([$studentId]);

    $insert = $pdo->prepare('INSERT INTO grades (student_id, subject, grade) VALUES (?, ?, ?)');
    $gradeValues = [];

    foreach ($subjects as $index => $subject) {
        $subject = trim((string) $subject);
        $grade = trim((string) ($grades[$index] ?? ''));

        if ($subject !== '' && $grade !== '' && is_numeric($grade)) {
            $numericGrade = max(0, min(100, (float) $grade));
            $insert->execute([$studentId, $subject, $numericGrade]);
            $gradeValues[] = $numericGrade;
        }
    }

    $gpa = calculate_gpa($gradeValues);
    $pdo->prepare('UPDATE students SET gpa = ? WHERE id = ?')->execute([$gpa, $studentId]);

    return $gpa;
}

function save_attendance(int $studentId, string $date, string $status, string $note = ''): void
{
    if ($date === '' || $status === '') {
        return;
    }

    $stmt = db()->prepare(
        'INSERT INTO attendance (student_id, attendance_date, status, note)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE status = VALUES(status), note = VALUES(note)'
    );
    $stmt->execute([$studentId, $date, $status, $note]);
}

function send_student_email(string $to, string $subject, string $message): bool
{
    $headers = 'From: ' . ADMIN_EMAIL_FROM . "\r\n" . 'Content-Type: text/plain; charset=UTF-8';

    // mail() works when a mail server is configured in XAMPP/php.ini.
    return @mail($to, $subject, $message, $headers);
}

function generate_student_pdf(array $student, array $grades, array $attendance): string
{
    if (!is_dir(REPORT_DIR)) {
        mkdir(REPORT_DIR, 0755, true);
    }

    $filename = 'student_report_' . (int) $student['id'] . '_' . date('Ymd_His') . '.pdf';
    $path = REPORT_DIR . $filename;

    $lines = [
        APP_NAME . ' Report',
        'Generated: ' . date('Y-m-d H:i:s'),
        'Student: ' . $student['first_name'] . ' ' . $student['last_name'],
        'Student Number: ' . $student['student_number'],
        'Email: ' . $student['email'],
        'Course: ' . $student['course'],
        'Year Level: ' . $student['year_level'],
        'GPA: ' . number_format((float) $student['gpa'], 2),
        '',
        'Grades:',
    ];

    foreach ($grades as $grade) {
        $lines[] = '- ' . $grade['subject'] . ': ' . $grade['grade'];
    }

    $lines[] = '';
    $lines[] = 'Attendance:';
    foreach ($attendance as $record) {
        $lines[] = '- ' . $record['attendance_date'] . ': ' . $record['status'] . ' ' . ($record['note'] ? '(' . $record['note'] . ')' : '');
    }

    write_simple_pdf($path, $lines);

    return 'reports/' . $filename;
}

function write_simple_pdf(string $path, array $lines): void
{
    $objects = [];
    $content = "BT\n/F1 12 Tf\n50 790 Td\n14 TL\n";

    foreach ($lines as $line) {
        $safeLine = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], (string) $line);
        $content .= '(' . $safeLine . ") Tj\nT*\n";
    }

    $content .= 'ET';
    $objects[] = "<< /Type /Catalog /Pages 2 0 R >>";
    $objects[] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
    $objects[] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>";
    $objects[] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
    $objects[] = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "\nendstream";

    $pdf = "%PDF-1.4\n";
    $offsets = [0];

    foreach ($objects as $index => $object) {
        $offsets[] = strlen($pdf);
        $pdf .= ($index + 1) . " 0 obj\n" . $object . "\nendobj\n";
    }

    $xref = strlen($pdf);
    $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";

    for ($i = 1; $i <= count($objects); $i++) {
        $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
    }

    $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF";
    file_put_contents($path, $pdf);
}
