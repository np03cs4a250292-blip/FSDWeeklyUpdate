<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "HTML Foundations",
        "description" => "Semantic structure, links, images and media.",
        "image" => "images/HTML.png",
        "alt" => "Orange cover with the HTML code symbol",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/HTML",
        "link_text" => "Open on MDN"
    ],
    [
        "title" => "CSS Layout",
        "description" => "Flexbox, Grid and responsive design.",
        "image" => "images/CSS.jpg",
        "alt" => "Purple cover with curly braces representing CSS",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout",
        "link_text" => "Open on MDN"
    ],
    [
        "title" => "PHP Basics",
        "description" => "Server-side logic, forms and sessions.",
        "image" => "images/PHP.jpg",
        "alt" => "Blue cover with the PHP opening tag",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ],
        "link" => "https://www.php.net/manual/en/getting-started.php",
        "link_text" => "Open php.net"
    ],
    [
        "title" => "MySQL Essentials",
        "description" => "Tables, queries and basic CRUD.",
        "image" => "images/SQL.png",
        "alt" => "Green cover with the letters SQL",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "link" => "https://www.w3schools.com/mysql/",
        "link_text" => "Open W3Schools"
    ]
];


//$beginnerCourses = array_filter(
    //$featuredCourses,
    //fn($course) => $course["category"]["Level"] === "Beginner"
//);

//$courseSummaries = array_map(
    //fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    //$featuredCourses
//);

//$totalWeeks = array_reduce(
    //$featuredCourses,
    //fn($total, $course) => $total + (int) $course["category"]["Length"],
    //0
//);

//Call the function
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>StudyNest For Student</title>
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
  </head>
  <body>
    <header>
      <div class="bar">
        <a class="logo" href="#top">StudyNest.</a>
        <nav class="menu" aria-label="Main navigation">
          <a href="#top">Home</a>
          <a href="#courses">Courses</a>
          <a href="#library">Library</a>
          <a href="#media">Watch &amp; Listen</a>
          <a href="#announcements">Announcements</a>
        </nav>
        <a class="btn" href="#join">Join free</a>
      </div>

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
          <img
            src="images/student.jpg"
            alt="Illustration of a student"
          />
        </figure>
      </section>
    </header>

    <div class="wrapper">
      <main>
        <section id="courses" class="block">
          <h2 id="courses-title">Featured courses</h2>
          <p class="lead">
            Start with the module you are taking this semester. Every course
            page lists its weekly topics and resources.
          </p>

          <div class="cards">

            <?php foreach($featuredCourses as $course): ?>
            <article class="card">
              <img
                src="<?php echo $course['image']; ?>"
                alt="<?php echo $course['alt']; ?>"
              />
              <div class="info">
                <h3><?php echo $course['title']; ?></h3>
                <p><?php echo $course['description']; ?></p>
                <p><strong>Level:</strong>
                  <?php echo $course['category']['Level']; ?>
                </p>
                <p><strong>Length:</strong>
                  <?php echo $course['category']['Length']; ?>
                <a
                  href="<?php echo $course['link']; ?>"
                  target="_blank"
                  rel="noopener"
                  >
                  <?php echo $course['link_text']; ?>
                </a>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Beginner Courses using array_filter() -->
        <section class="block">
          <h2>Beginner Courses</h2>
          <p class="lead">
            Start learning with these beginner-friendly courses.
          </p>

          <div class="cards">

            <?php foreach($beginnerCourses as $course): ?>
            <article class="card">
              <img
                src="<?php echo $course['image']; ?>"
                alt="<?php echo $course['alt']; ?>"
              />
              <div class="info">
                <h3><?php echo $course['title']; ?></h3>
                <p><?php echo $course['description']; ?></p>
                <p><strong>Level:</strong>
                  <?php echo $course['category']['Level']; ?>
                </p>
                <p><strong>Length:</strong>
                  <?php echo $course['category']['Length']; ?>
                <a
                  href="<?php echo $course['link']; ?>"
                  target="_blank"
                  rel="noopener"
                  >
                  <?php echo $course['link_text']; ?>
                </a>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Course at a glance using array_map() -->
        <section class="block">
          <h2>Course at a glance</h2>
          <p class="lead">
            Check the duration of each available course.
          </p>

          <ul>
            <?php foreach($courseSummaries as $summary): ?>
            <li><?php echo $summary; ?></li>
            <?php endforeach; ?>
          </ul>
        </section>

        <!-- Total Study Time using array_reduce() -->
        <section class="block">
          <h2>Total Study Time</h2>
          <p>
            Total study time: <?php echo formatDuration($totalWeeks); ?>
          </p>
        </section>

        <section id="library" class="block">
          <h2 id="library-title">Study library</h2>
          <p class="lead">Pick a type of resource and jump straight in.</p>

          <div class="library">
            <article class="box">
              <h3>Study guides</h3>
              <ul>
                <li>
                  <a
                    href="https://www.w3schools.com/html/html5_semantic_elements.asp"
                    target="_blank"
                    rel="noopener"
                    >HTML semantic elements
                  </a>
                </li>
                <li>
                  <a
                    href="https://www.w3schools.com/css/css3_flexbox.asp"
                    target="_blank"
                    rel="noopener"
                    >CSS Flexbox cheat sheet
                  </a>
                </li>
                <li>
                  <a
                    href="https://www.w3schools.com/css/css_grid.asp"
                    target="_blank"
                    rel="noopener"
                    >CSS Grid cheat sheet</a
                  >
                </li>
                <li>
                  <a
                    href="https://www.w3schools.com/css/css3_mediaqueries.asp"
                    target="_blank"
                    rel="noopener"
                    >Media queries explained
                  </a>
                </li>
              </ul>
            </article>
            <article class="box">
              <h3>Practice games</h3>
              <ul>
                <li>
                  <a
                    href="https://flexboxfroggy.com/"
                    target="_blank"
                    rel="noopener"
                    >Flexbox Froggy (levels 1 to 24)
                  </a>
                </li>
                <li>
                  <a
                    href="https://cssgridgarden.com/"
                    target="_blank"
                    rel="noopener"
                    >Grid Garden (levels 1 to 28)
                  </a>
                </li>
                <li>
                  <a href="https://codepen.io/" target="_blank" rel="noopener"
                    >CodePen sandbox
                </a>
                </li>
              </ul>
            </article>
            <article class="box">
              <h3>Design inspiration</h3>
              <ul>
                <li>
                  <a href="https://mobbin.com" target="_blank" rel="noopener"
                    >Mobbin: real app screens
                  </a>
                </li>
                <li>
                  <a href="https://land-book.com" target="_blank" rel="noopener"
                    >Land-book: landing pages
                  </a>
                </li>
                <li>
                  <a
                    href="https://fonts.google.com"
                    target="_blank"
                    rel="noopener"
                    >Google Fonts
                  </a>
                </li>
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
                <video
                  controls
                  preload="metadata"
                  poster="images/video-poster.jpg"
                >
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
                Twenty seconds of calm sound and to refresh your mind, reduce stress, and bring a moment of peace to your day
              </p>
            </article>
          </div>
        </section>

        <section id="join" class="block join" aria-labelledby="join-title">
          <h2 id="join-title">Join StudyNest</h2>
          <p>Create a free account to save courses and get weekly reminders.</p>
          <a class="btn" href="mailto:Samrat@example.edu.np"
            >Email us to join
          </a>
        </section>
      </main>

      <aside
        class="side"
        id="announcements"
        aria-label="Announcements and deadlines"
      >
        <section class="note">
          <h2 id="ann-title">Announcements</h2>
          <ul>
            <li>
              <strong>Week 1:</strong> Workshop uploads due to the student
              server.
            </li>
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

    <footer>
      <div class="cols">
        <section>
          <h2>StudyNest.</h2>
          <p>
            A student learning resource platform built for 5CS045 Full Stack Web
            Development.
          </p>
        </section>
        <nav aria-label="Footer links">
          <h2>Explore</h2>
          <a href="#courses">Courses</a>
          <a href="#library">Library</a>
          <a href="#media">Watch &amp; Listen</a>
        </nav>
        <section>
          <h2>Contact</h2>
          <address>
            Herald College Kathmandu<br />
            <a href="mailto:Samrat@example.edu.np">Samrat@example.edu.np</a>
          </address>
        </section>
      </div>
      <p class="copy">
        <small>&copy; 2026 StudyNest. Built with HTML and CSS only.</small>
      </p>
    </footer>
  </body>
</html>