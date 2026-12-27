<?php
require __DIR__ . '/auth_check.php';   // login required
require __DIR__ . '/connect.php';
require_once 'functions.php';

// ---------- Part 2: search, filter and pagination ----------
$search  = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$filter  = isset($_GET['filter']) && is_string($_GET['filter']) ? trim($_GET['filter']) : '';
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// Levels for the filter dropdown. They are also the only allowed filter values.
$stmt = $pdo->prepare('SELECT level_name FROM levels ORDER BY level_id');
$stmt->execute();
$levelNames = $stmt->fetchAll(PDO::FETCH_COLUMN);
if (!in_array($filter, $levelNames, true)) {
    $filter = '';
}

$where  = [];
$params = [];
if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($filter !== '') {
    $where[] = 'l.level_name = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM courses c INNER JOIN levels l ON c.level_id = l.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$fields = 'c.course_id, c.title, c.description, c.image, c.alt,
           c.length_weeks, c.link, c.link_text, l.level_name';

$sql = 'SELECT ' . $fields
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Week 2 features use ALL courses, not just the current page
$stmt = $pdo->prepare(
    'SELECT ' . $fields . $fromSql . ' ORDER BY c.course_id DESC'
);
$stmt->execute();
$allCourses = $stmt->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);

$pageTitle = 'StudyNest For Student';
$showHero  = true;
require __DIR__ . '/header.php';
?>

    <div class="wrapper">
      <main>
        <section id="courses" class="block">
          <h2 id="courses-title">Featured courses</h2>
          <p class="lead">
            Start with the module you are taking this semester. Every course
            page lists its weekly topics and resources.
          </p>
          <p><a class="btn" href="add.php">Add Course</a></p>

          <form method="get" action="index.php#courses" class="search-form">
            <input type="search" name="q" placeholder="Search courses"
                   aria-label="Search courses" value="<?= e($search) ?>">
            <select name="filter" aria-label="Filter by level">
              <option value="">All levels</option>
              <?php foreach ($levelNames as $name): ?>
                <option value="<?= e($name) ?>" <?= $filter === $name ? 'selected' : '' ?>><?= e($name) ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Search</button>
            <a href="index.php#courses">Reset</a>
          </form>
          <p class="meta"><?= (int) $totalRecords ?> course(s) found</p>

          <div class="cards">
            <?php if (!$rows): ?>
              <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($rows as $row): ?>
              <article class="card">
                <?php if (!empty($row['image'])): ?>
                  <img src="<?= e(imageSrc($row['image'])) ?>" alt="<?= e($row['alt'] ?: $row['title']) ?>" />
                <?php endif; ?>
                <div class="info">
                  <span class="tag"><?= e($row['level_name']) ?></span>
                  <h3><?= e($row['title']) ?></h3>
                  <p><?= e($row['description'] ?? '') ?></p>
                  <p class="meta"><?= e(formatDuration((int) $row['length_weeks'])) ?></p>
                  <?php if (!empty($row['link'])): ?>
                    <a href="<?= e($row['link']) ?>" target="_blank" rel="noopener"><?= e($row['link_text'] ?: 'Open course') ?></a>
                  <?php endif; ?>
                  <p class="card-actions">
                    <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
                  </p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Pagination">
              <?php
              for ($i = 1; $i <= $totalPages; $i++) {
                  $linkParams = ['page' => $i];
                  if ($search !== '') {
                      $linkParams['q'] = $search;
                  }
                  if ($filter !== '') {
                      $linkParams['filter'] = $filter;
                  }
                  $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                  $class = $i === $page ? ' class="current" aria-current="page"' : '';
                  echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
              }
              ?>
            </nav>
          <?php endif; ?>
        </section>

        <section id="beginner" class="block">
          <h2 id="beginner-title">Beginner courses</h2>
          <p class="lead">New to web development? Start with these.</p>

          <div class="cards">
            <?php if (!$beginnerCourses): ?>
              <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($beginnerCourses as $row): ?>
              <article class="card">
                <?php if (!empty($row['image'])): ?>
                  <img src="<?= e(imageSrc($row['image'])) ?>" alt="<?= e($row['alt'] ?: $row['title']) ?>" />
                <?php endif; ?>
                <div class="info">
                  <span class="tag tag-beginner"><?= e($row['level_name']) ?></span>
                  <h3><?= e($row['title']) ?></h3>
                  <p><?= e($row['description'] ?? '') ?></p>
                  <?php if (!empty($row['link'])): ?>
                    <a href="<?= e($row['link']) ?>" target="_blank" rel="noopener"><?= e($row['link_text'] ?: 'Open course') ?></a>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="glance" class="block">
          <h2 id="glance-title">Course at a glance</h2>
          <?php if (!$courseSummaries): ?>
            <p>No records found.</p>
          <?php else: ?>
            <ul class="glance">
              <?php foreach ($courseSummaries as $summary): ?>
                <li><?= e($summary) ?></li>
              <?php endforeach; ?>
            </ul>
            <p class="total">Total study time: <?= e(formatDuration($totalWeeks)) ?></p>
          <?php endif; ?>
        </section>

        <section id="library" class="block">
          <h2 id="library-title">Study library</h2>
          <p class="lead">Pick a type of resource and jump straight in.</p>

          <div class="library">
            <article class="box">
              <h3>Study guides</h3>
              <ul>
                <li><a href="https://www.w3schools.com/html/html5_semantic_elements.asp" target="_blank" rel="noopener">HTML semantic elements</a></li>
                <li><a href="https://www.w3schools.com/css/css3_flexbox.asp" target="_blank" rel="noopener">CSS Flexbox cheat sheet</a></li>
                <li><a href="https://www.w3schools.com/css/css_grid.asp" target="_blank" rel="noopener">CSS Grid cheat sheet</a></li>
                <li><a href="https://www.w3schools.com/css/css3_mediaqueries.asp" target="_blank" rel="noopener">Media queries explained</a></li>
              </ul>
            </article>
            <article class="box">
              <h3>Practice games</h3>
              <ul>
                <li><a href="https://flexboxfroggy.com/" target="_blank" rel="noopener">Flexbox Froggy (levels 1 to 24)</a></li>
                <li><a href="https://cssgridgarden.com/" target="_blank" rel="noopener">Grid Garden (levels 1 to 28)</a></li>
                <li><a href="https://codepen.io/" target="_blank" rel="noopener">CodePen sandbox</a></li>
              </ul>
            </article>
            <article class="box">
              <h3>Design inspiration</h3>
              <ul>
                <li><a href="https://mobbin.com" target="_blank" rel="noopener">Mobbin: real app screens</a></li>
                <li><a href="https://land-book.com" target="_blank" rel="noopener">Land-book: landing pages</a></li>
                <li><a href="https://fonts.google.com" target="_blank" rel="noopener">Google Fonts</a></li>
              </ul>
            </article>

            <figure class="box wide">
              <img
                src="images/FlexboxVSGrid.png"
                alt="Diagram comparing Flexbox, which works in one direction, with Grid, which works in rows and columns"
              />
              <figcaption>
                Rule of thumb: one direction means Flexbox, two directions means
                Grid.
              </figcaption>
            </figure>
          </div>
        </section>

        <section id="media" class="block">
          <h2 id="media-title">Watch and listen</h2>
          <p class="lead">
            Short lessons you can use on the bus or at your desk.
          </p>

          <div class="row">
            <article class="item">
              <figure>
                <video controls preload="metadata" poster="images/video-poster.jpg">
                  <source src="media/flexbox-intro.mp4" type="video/mp4" />
                  Your browser does not support the video tag.
                </video>
                <figcaption>Video: Flexbox in 8 seconds</figcaption>
              </figure>
            </article>
            <article class="item">
              <figure>
                <figcaption>Podcast: Focus music for study sessions</figcaption>
                <audio controls preload="metadata">
                  <source src="media/focus-music.mp3" type="audio/mpeg" />
                  Your browser does not support the audio tag.
                </audio>
              </figure>
              <p>
                Twenty seconds of calm sound and to refresh your mind, reduce
                stress, and bring a moment of peace to your day
              </p>
            </article>
          </div>
        </section>

        <section id="join" class="block join" aria-labelledby="join-title">
          <h2 id="join-title">Join StudyNest</h2>
          <p>Create a free account to save courses and get weekly reminders.</p>
          <a class="btn" href="mailto:Samrat@example.edu.np">Email us to join</a>
        </section>
      </main>

      <aside class="side" id="announcements" aria-label="Announcements and deadlines">
        <section class="note">
          <h2 id="ann-title">Announcements</h2>
          <ul>
            <li><strong>Week 1:</strong> Workshop uploads due to the student server.</li>
            <li><strong>Week 7:</strong> Practical exam on MySQL and PHP.</li>
            <li><strong>Week 13:</strong> Final site demo and viva.</li>
          </ul>
        </section>
        <section class="note">
          <h2 id="tips-title">Study tips</h2>
          <ol>
            <li>Test layouts at 375, 768 and 1200 px.</li>
            <li>Commit to Git after every working change.</li>
            <li>Read the docs before searching forums.</li>
          </ol>
        </section>
      </aside>
    </div>

<?php require __DIR__ . '/footer.php'; ?>
