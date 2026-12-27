<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/session_config.php';

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (mb_strlen($username) > 50) {
        $error = 'Username must be 50 characters or fewer.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register | StudyNest';
require __DIR__ . '/header.php';
?>

    <main class="narrow">
      <h1>Register</h1>

      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50"
               autocomplete="username" value="<?= e($username) ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               autocomplete="new-password">

        <button type="submit" class="btn">Register</button>
        <p>Already registered? <a href="login.php">Login</a></p>
      </form>
    </main>

<?php require __DIR__ . '/footer.php'; ?>
