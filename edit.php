<?php
require __DIR__ . '/auth_check.php';   // login required
require __DIR__ . '/connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, level_id, title, description, image, length_weeks, link, link_text
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$stmt = $pdo->prepare('SELECT level_id, level_name FROM levels ORDER BY level_id');
$stmt->execute();
$levels = $stmt->fetchAll();
$levelIds = array_map('intval', array_column($levels, 'level_id'));

// Start with what is saved. A failed POST replaces these with what was typed.
$values = [
    'title'        => $record['title'],
    'description'  => $record['description'],
    'level_id'     => $record['level_id'],
    'length_weeks' => $record['length_weeks'],
    'link'         => $record['link'] ?? '',
    'link_text'    => $record['link_text'] ?? '',
];
$currentImage = $record['image'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $current) {
        $values[$field] = trim($_POST[$field] ?? '');
    }

    $errors = validateCourse($values, $levelIds);

    // ---------- Part 2: secure image upload ----------
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $link     = $values['link'] !== '' ? $values['link'] : null;
            $linkText = $link === null ? null : ($values['link_text'] !== '' ? $values['link_text'] : 'Open course');

            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET level_id = :level_id, title = :title, description = :description,
                     image = COALESCE(:image, image),
                     length_weeks = :length_weeks, link = :link, link_text = :link_text
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'level_id'     => (int) $values['level_id'],
                'title'        => $values['title'],
                'description'  => $values['description'],
                'image'        => $imageFile, // NULL keeps the current image
                'length_weeks' => (int) $values['length_weeks'],
                'link'         => $link,
                'link_text'    => $linkText,
                'id'           => $id,
            ]);

            // A new file was saved: remove the old uploaded file.
            // Stored paths like images/HTML.png are site images, never deleted.
            if ($imageFile !== null && !empty($record['image'])
                && strpos($record['image'], '/') === false) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit Course | StudyNest';
require __DIR__ . '/header.php';
?>

    <main class="narrow">
      <h1>Edit Course</h1>
      <?php
      $buttonText = 'Save changes';
      require __DIR__ . '/course-form.php';
      ?>
    </main>

<?php require __DIR__ . '/footer.php'; ?>
