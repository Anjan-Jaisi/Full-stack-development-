<?php
require_once 'functions.php';

// Task 2: all course data stored in one array
$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Learn HTML, CSS and the basics of building websites.",
        "image" => "https://picsum.photos/id/0/400/250",
        "alt" => "Laptop with code on the screen",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "Programming Basics",
        "description" => "Start with variables, loops and simple problem solving.",
        "image" => "https://picsum.photos/id/180/400/250",
        "alt" => "Computer and notes on a desk",
        "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
        "title" => "Mathematics",
        "description" => "Revise algebra, geometry and statistics step by step.",
        "image" => "https://picsum.photos/id/119/400/250",
        "alt" => "Mathematics notes and a calculator",
        "category" => ["Level" => "Intermediate", "Length" => "4 weeks"]
    ],
    [
        "title" => "English Writing",
        "description" => "Improve your grammar, essays and reports.",
        "image" => "https://picsum.photos/id/24/400/250",
        "alt" => "Open book on a table",
        "category" => ["Level" => "Intermediate", "Length" => "4 weeks"]
    ]
];

// Tasks 3-5: use the functions from functions.php
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyNest - Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header -->
  <header class="site-header">
    <div class="brand">
      <img src="https://picsum.photos/id/1/80/80" alt="StudyNest logo showing a laptop on a desk" class="logo">
      <div>
        <h1>StudyNest</h1>
        <p>Learn. Practice. Grow.</p>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="main-nav">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#multimedia">Multimedia</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <div class="page-layout">

    <main>

      <!-- Home / Intro -->
      <section id="home" class="intro">
        <h2>Welcome to StudyNest</h2>
        <p>StudyNest is a free platform where students can find courses, study materials, tutorials and helpful academic information in one place.</p>
        <figure>
          <img src="https://picsum.photos/id/20/900/400" alt="Notebook, pen and coffee on a study table">
          <figcaption>A good study space helps you stay focused.</figcaption>
        </figure>
      </section>

      <!-- All Courses (foreach loop) -->
      <section id="courses">
        <h2>Popular Courses</h2>
        <div class="card-group">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <p><strong><?= $course["category"]["Level"] ?></strong> &middot; <?= $course["category"]["Length"] ?></p>
            <a href="#">View course</a>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Beginner Courses (array_filter via getCoursesByLevel) -->
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-group">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <p><strong><?= $course["category"]["Level"] ?></strong> &middot; <?= $course["category"]["Length"] ?></p>
            <a href="#">View course</a>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Course at a glance (array_map via getCourseSummaries) + total (array_reduce) -->
      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <!-- Study Materials (Grid) -->
      <section id="materials">
        <h2>Study Materials</h2>
        <div class="resource-grid">
          <article class="resource featured">
            <h3>Featured: HTML &amp; CSS Cheat Sheet</h3>
            <p>A quick guide to the most used tags and properties. Perfect for this week's workshop.</p>
            <ul>
              <li>Common HTML tags</li>
              <li>Flexbox properties</li>
              <li>Grid properties</li>
              <li>Media query examples</li>
            </ul>
          </article>

          <article class="resource">
            <h3>Lecture Notes</h3>
            <p>Weekly notes for every module.</p>
            <a href="#">Download notes</a>
          </article>

          <article class="resource">
            <h3>Practice Questions</h3>
            <p>Test your knowledge with exercises.</p>
            <a href="#">Start practice</a>
          </article>

          <article class="resource">
            <h3>Past Papers</h3>
            <p>Previous exam papers for revision.</p>
            <a href="#">View papers</a>
          </article>

          <article class="resource">
            <h3>Useful Links</h3>
            <ul>
              <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
              <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a></li>
              <li><a href="https://css-tricks.com" target="_blank">CSS-Tricks</a></li>
            </ul>
          </article>
        </div>
      </section>

      <!-- Multimedia -->
      <section id="multimedia">
        <h2>Video and Audio Lessons</h2>

        <article class="media-item">
          <h3>Video Lesson: Introduction to Web Design</h3>
          <video controls width="100%" poster="https://picsum.photos/id/60/800/400">
            <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        </article>

        <article class="media-item">
          <h3>Audio Lesson: Study Tips Podcast</h3>
          <audio controls>
            <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
          </audio>
        </article>
      </section>

      <!-- Announcements -->
      <section id="announcements">
        <h2>Announcements</h2>
        <article class="announcement">
          <h3>New Web Development Module</h3>
          <p>The new module starts next Monday. Join early to get all the materials.</p>
        </article>
        <article class="announcement">
          <h3>Library Hours Extended</h3>
          <p>The college library will stay open until 8 PM during exam weeks.</p>
        </article>
      </section>

    </main>

    <!-- Sidebar -->
    <aside>
      <section class="side-box">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">All Courses</a></li>
          <li><a href="#materials">Download Notes</a></li>
          <li><a href="#multimedia">Watch Videos</a></li>
          <li><a href="#announcements">Latest News</a></li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Study Tips</h2>
        <ol>
          <li>Make a weekly timetable.</li>
          <li>Take short breaks.</li>
          <li>Revise a little every day.</li>
          <li>Ask questions early.</li>
        </ol>
      </section>

      <section class="side-box">
        <h2>Upcoming Dates</h2>
        <ul>
          <li>Assignment due: Friday</li>
          <li>Workshop: Next Monday</li>
          <li>Mid-term exam: In 3 weeks</li>
        </ul>
      </section>
    </aside>

  </div>

  <!-- Footer -->
  <footer id="contact">
    <div class="footer-grid">
      <div>
        <h3>StudyNest</h3>
        <p>A simple learning resource platform for students.</p>
      </div>
      <div>
        <h3>Contact</h3>
        <p>Email: info@studynest.edu</p>
        <p>Phone: 01-0000000</p>
      </div>
      <div>
        <h3>Follow Us</h3>
        <ul>
          <li><a href="#">Facebook</a></li>
          <li><a href="#">YouTube</a></li>
          <li><a href="#">GitHub</a></li>
        </ul>
      </div>
    </div>
    <p class="copyright">&copy; 2026 StudyNest. All rights reserved.</p>
  </footer>

</body>
</html>