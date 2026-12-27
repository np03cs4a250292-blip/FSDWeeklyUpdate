<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// Already logged in? Go straight to the main page.
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}

$pageTitle = 'Login | StudyNest';
require __DIR__ . '/header.php';
?>

    <main class="narrow">
      <h1>Login</h1>
      <p>Log in to open StudyNest.</p>

      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50"
               autocomplete="username" value="<?= e($username) ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               autocomplete="current-password">

        <button type="submit" class="btn">Login</button>
        <p>No account yet? <a href="register.php">Register</a></p>
      </form>
    </main>

<?php require __DIR__ . '/footer.php'; ?>
