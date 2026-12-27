<?php
require __DIR__ . '/auth_check.php';   // login required
require __DIR__ . '/connect.php';
require_once 'functions.php';

// Levels for the dropdown (also used to check the chosen level is real)
$stmt = $pdo->prepare('SELECT level_id, level_name FROM levels ORDER BY level_id');
$stmt->execute();
$levels = $stmt->fetchAll();
$levelIds = array_map('intval', array_column($levels, 'level_id'));

$errors = [];
$values = [
    'title' => '', 'description' => '', 'level_id' => '',
    'length_weeks' => '', 'link' => '', 'link_text' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $default) {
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
            // Check the real file type from its content, not the file name
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Move the file only when everything else is valid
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
                'INSERT INTO courses (level_id, title, description, image, length_weeks, link, link_text)
                 VALUES (:level_id, :title, :description, :image, :length_weeks, :link, :link_text)'
            );
            $stmt->execute([
                'level_id'     => (int) $values['level_id'],
                'title'        => $values['title'],
                'description'  => $values['description'],
                'image'        => $imageFile, // NULL when no file was chosen
                'length_weeks' => (int) $values['length_weeks'],
                'link'         => $link,
                'link_text'    => $linkText,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            // Saving failed: remove the file we just moved
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add Course | StudyNest';
require __DIR__ . '/header.php';
?>

    <main class="narrow">
      <h1>Add Course</h1>
      <?php
      $buttonText = 'Add';
      require __DIR__ . '/course-form.php';
      ?>
    </main>

<?php require __DIR__ . '/footer.php'; ?>
