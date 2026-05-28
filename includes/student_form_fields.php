<?php
$student = $student ?? [];
$errors = $errors ?? [];
function old_value(string $key, array $student): string
{
    return (string) ($_POST[$key] ?? $student[$key] ?? '');
}
?>
<div class="form-grid">
    <div>
        <label for="student_number">Student Number</label>
        <input type="text" id="student_number" name="student_number" value="<?= e(old_value('student_number', $student)); ?>" required>
        <small><?= e($errors['student_number'] ?? ''); ?></small>
    </div>
    <div>
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" value="<?= e(old_value('first_name', $student)); ?>" required>
        <small><?= e($errors['first_name'] ?? ''); ?></small>
    </div>
    <div>
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" value="<?= e(old_value('last_name', $student)); ?>" required>
        <small><?= e($errors['last_name'] ?? ''); ?></small>
    </div>
    <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e(old_value('email', $student)); ?>" required>
        <small><?= e($errors['email'] ?? ''); ?></small>
    </div>
    <div>
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="<?= e(old_value('phone', $student)); ?>" required>
        <small><?= e($errors['phone'] ?? ''); ?></small>
    </div>
    <div>
        <label for="date_of_birth">Date of Birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="<?= e(old_value('date_of_birth', $student)); ?>" required>
        <small><?= e($errors['date_of_birth'] ?? ''); ?></small>
    </div>
    <div>
        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
            <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                <option value="<?= e($gender); ?>" <?= old_value('gender', $student) === $gender ? 'selected' : ''; ?>><?= e($gender); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="course">Course</label>
        <input type="text" id="course" name="course" value="<?= e(old_value('course', $student)); ?>" required>
        <small><?= e($errors['course'] ?? ''); ?></small>
    </div>
    <div>
        <label for="year_level">Year Level</label>
        <input type="number" id="year_level" name="year_level" min="1" max="6" value="<?= e(old_value('year_level', $student)); ?>" required>
        <small><?= e($errors['year_level'] ?? ''); ?></small>
    </div>
    <div>
        <label for="photo">Student Photo</label>
        <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp">
        <?php if (!empty($student['photo'])): ?>
            <p class="hint">Current photo: <?= e($student['photo']); ?></p>
        <?php endif; ?>
    </div>
</div>
<label for="address">Address</label>
<textarea id="address" name="address" rows="3" required><?= e(old_value('address', $student)); ?></textarea>
<small><?= e($errors['address'] ?? ''); ?></small>

<h2>Grades for GPA Calculation</h2>
<div class="grade-grid">
    <?php for ($i = 0; $i < 3; $i++): ?>
        <input type="text" name="subjects[]" placeholder="Subject <?= $i + 1; ?>" value="<?= e($_POST['subjects'][$i] ?? $grades[$i]['subject'] ?? ''); ?>">
        <input type="number" name="grades[]" min="0" max="100" step="0.01" placeholder="Grade 0-100" value="<?= e($_POST['grades'][$i] ?? $grades[$i]['grade'] ?? ''); ?>">
    <?php endfor; ?>
</div>

<h2>Attendance Management</h2>
<div class="form-grid">
    <div>
        <label for="attendance_date">Attendance Date</label>
        <input type="date" id="attendance_date" name="attendance_date" value="<?= e($_POST['attendance_date'] ?? date('Y-m-d')); ?>">
    </div>
    <div>
        <label for="attendance_status">Status</label>
        <select id="attendance_status" name="attendance_status">
            <?php foreach (['Present', 'Absent', 'Late', 'Excused'] as $status): ?>
                <option value="<?= e($status); ?>" <?= ($_POST['attendance_status'] ?? '') === $status ? 'selected' : ''; ?>><?= e($status); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="wide">
        <label for="attendance_note">Attendance Note</label>
        <input type="text" id="attendance_note" name="attendance_note" value="<?= e($_POST['attendance_note'] ?? ''); ?>" placeholder="Optional note">
    </div>
</div>
