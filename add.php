<?php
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

    if (!$errors) {
        $link     = $values['link'] !== '' ? $values['link'] : null;
        $linkText = $link === null ? null : ($values['link_text'] !== '' ? $values['link_text'] : 'Open course');

        $stmt = $pdo->prepare(
            'INSERT INTO courses (level_id, title, description, length_weeks, link, link_text)
             VALUES (:level_id, :title, :description, :length_weeks, :link, :link_text)'
        );
        $stmt->execute([
            'level_id'     => (int) $values['level_id'],
            'title'        => $values['title'],
            'description'  => $values['description'],
            'length_weeks' => (int) $values['length_weeks'],
            'link'         => $link,
            'link_text'    => $linkText,
        ]);
        header('Location: index.php');
        exit;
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