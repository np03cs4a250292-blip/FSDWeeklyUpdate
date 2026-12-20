<?php
require __DIR__ . '/connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, level_id, title, description, length_weeks, link, link_text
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
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $current) {
        $values[$field] = trim($_POST[$field] ?? '');
    }

    $errors = validateCourse($values, $levelIds);

    if (!$errors) {
        $link     = $values['link'] !== '' ? $values['link'] : null;
        $linkText = $link === null ? null : ($values['link_text'] !== '' ? $values['link_text'] : 'Open course');

        $stmt = $pdo->prepare(
            'UPDATE courses
             SET level_id = :level_id, title = :title, description = :description,
                 length_weeks = :length_weeks, link = :link, link_text = :link_text
             WHERE course_id = :id'
        );
        $stmt->execute([
            'level_id'     => (int) $values['level_id'],
            'title'        => $values['title'],
            'description'  => $values['description'],
            'length_weeks' => (int) $values['length_weeks'],
            'link'         => $link,
            'link_text'    => $linkText,
            'id'           => $id,
        ]);
        header('Location: index.php');
        exit;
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