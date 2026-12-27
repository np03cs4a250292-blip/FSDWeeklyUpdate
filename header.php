<?php
// header.php: shared <head> and top bar. Set $pageTitle (and $showHero) first.
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/session_config.php';
$loggedIn  = isset($_SESSION['user_id']);
$pageTitle = $pageTitle ?? 'StudyNest For Student';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= e($pageTitle) ?></title>
    <meta
      name="description"
      content="Courses, study materials, videos and podcasts for Herald College students."
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Sora:wght@500;700;800&family=Nunito+Sans:wght@400;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/week2.css" />
    <link rel="stylesheet" href="css/workshop.css" />
  </head>
  <body>
    <header>
      <div class="bar">
        <a class="logo" href="index.php">StudyNest.</a>
<?php if ($loggedIn): ?>
        <nav class="menu" aria-label="Main navigation">
          <a href="index.php#top">Home</a>
          <a href="index.php#courses">Courses</a>
          <a href="index.php#beginner">Beginner</a>
          <a href="index.php#library">Library</a>
          <a href="index.php#media">Watch &amp; Listen</a>
          <a href="index.php#announcements">Announcements</a>
          <a href="add.php">Add Course</a>
        </nav>
        <a class="btn" href="logout.php">Logout (<?= e($_SESSION['username'] ?? '') ?>)</a>
<?php else: ?>
        <nav class="menu" aria-label="Account">
          <a href="login.php">Login</a>
          <a href="register.php">Register</a>
        </nav>
<?php endif; ?>
      </div>
<?php if (!empty($showHero)): ?>

      <section class="hero" id="top">
        <div class="intro">
          <h1 id="hero-title">Study smarter with everything in one nest</h1>
          <p>
            Course notes, short videos, podcasts and practice links for your
            modules, organised by week so you always know what to open next.
          </p>
          <div class="actions">
            <a class="btn" href="#courses">Browse courses</a>
            <ul class="stats">
              <li><strong>40+</strong> study guides</li>
              <li><strong>12</strong> video lessons</li>
              <li><strong>6</strong> weekly podcasts</li>
            </ul>
          </div>
        </div>
        <figure class="pic">
          <img src="images/student.jpg" alt="Illustration of a student" />
        </figure>
      </section>
<?php endif; ?>
    </header>
