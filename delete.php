<?php
require __DIR__ . '/auth_check.php';   // login required
require __DIR__ . '/connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

// A course that still has resources cannot be deleted (foreign key)
$stmt = $pdo->prepare('SELECT COUNT(*) FROM resources WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$resourceCount = (int) $stmt->fetchColumn();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($resourceCount > 0) {
        $error = 'This course still has resources. Delete them first.';
    } else {
        try {
            $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
            $del->execute(['id' => $id]);

            // Remove the uploaded image file after the DELETE.
            // Stored paths like images/HTML.png are site images, never deleted.
            if (!empty($record['image']) && strpos($record['image'], '/') === false) {
                $path = __DIR__ . '/uploads/' . basename($record['image']);
                if (is_file($path)) {
                    unlink($path);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'This record could not be deleted.';
        }
    }
}

$pageTitle = 'Delete Course | StudyNest';
require __DIR__ . '/header.php';
?>

    <main class="narrow">
      <h1>Delete Course</h1>

      <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
      <?php endif; ?>

      <p>Are you sure you want to delete
        <strong><?= e($record['title']) ?></strong>?</p>
      <form method="post">
        <button type="submit" class="btn btn-danger">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </main>

<?php require __DIR__ . '/footer.php'; ?>
