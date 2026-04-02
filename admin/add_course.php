<?php
/**
 * SkillPro Institute - Admin: Add Course
 * File: admin/add_course.php
 * Description: Form to add a new course to the catalogue.
 */

$pageTitle  = 'Add New Course';
$activePage = 'courses';
require_once __DIR__ . '/partials/admin_header.php';

$errors = [];
$old    = [];

// Load instructors for dropdown
$instructors = fetchAll($pdo, 'SELECT id, name FROM instructors ORDER BY name');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $title         = sanitize($_POST['title']         ?? '');
        $category      = sanitize($_POST['category']      ?? '');
        $duration      = sanitize($_POST['duration']      ?? '');
        $fee           = (float)($_POST['fee']            ?? 0);
        $instructor_id = (int)($_POST['instructor_id']    ?? 0);
        $description   = sanitize($_POST['description']   ?? '');

        $old = compact('title','category','duration','fee','instructor_id','description');

        // Validation
        if (empty($title))    $errors[] = 'Course title is required.';
        if (empty($category)) $errors[] = 'Category is required.';
        if (empty($duration)) $errors[] = 'Duration is required.';
        if ($fee < 0)         $errors[] = 'Fee cannot be negative.';

        if (empty($errors)) {
            execute($pdo,
                'INSERT INTO courses (title, category, duration, fee, instructor_id, description)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$title, $category, $duration, $fee,
                 $instructor_id ?: null, $description]
            );
            setFlash('success', "Course '$title' added successfully!");
            redirect('courses.php');
        }
    }
}

$csrfToken = generateCsrfToken();
?>

<div style="max-width:760px;">
    <a href="courses.php" class="btn btn-outline btn-sm" style="margin-bottom:20px;">
        <i class="fas fa-arrow-left"></i> Back to Courses
    </a>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:16px;">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3 style="font-weight:700;">
                <i class="fas fa-plus-circle" style="color:var(--primary);"></i>
                Add New Course
            </h3>
        </div>
        <div class="card-body">
            <form id="courseForm" method="POST" action="add_course.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label for="title">Course Title *</label>
                        <input type="text" id="title" name="title" class="form-control"
                               placeholder="e.g. Full Stack Web Development"
                               value="<?= htmlspecialchars($old['title'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">Select category...</option>
                            <?php
                            $categories = ['Web Development','Data Science','Design','Artificial Intelligence','Marketing','Business','Other'];
                            foreach ($categories as $cat):
                            ?>
                                <option value="<?= $cat ?>" <?= ($old['category'] ?? '') === $cat ? 'selected' : '' ?>>
                                    <?= $cat ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="duration">Duration *</label>
                        <select id="duration" name="duration" class="form-control" required>
                            <option value="">Select duration...</option>
                            <?php
                            $durations = ['1 Month','2 Months','3 Months','4 Months','5 Months','6 Months','1 Year'];
                            foreach ($durations as $dur):
                            ?>
                                <option value="<?= $dur ?>" <?= ($old['duration'] ?? '') === $dur ? 'selected' : '' ?>>
                                    <?= $dur ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fee">Course Fee (₹) *</label>
                        <input type="number" id="fee" name="fee" class="form-control"
                               placeholder="0.00" min="0" step="100"
                               value="<?= htmlspecialchars($old['fee'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="instructor_id">Assign Instructor</label>
                        <select id="instructor_id" name="instructor_id" class="form-control">
                            <option value="">Select instructor (optional)</option>
                            <?php foreach ($instructors as $instr): ?>
                                <option value="<?= $instr['id'] ?>"
                                    <?= ($old['instructor_id'] ?? 0) == $instr['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($instr['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label for="description">Course Description</label>
                        <textarea id="description" name="description" class="form-control"
                                  placeholder="Describe what students will learn..."
                                  rows="5"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                    </div>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add Course
                    </button>
                    <a href="courses.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>
