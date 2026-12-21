<?php
require_once 'functions.php';

$courses = [
  [
    "title" => 'Java Object-Oriented Programming',
    "description" => 'Classes, inheritance, interfaces and building desktop apps with Swing.',
    "img" => 'images/java.jpg',
    "alt" => 'Illustration of a code editor window with colourful lines of Java code',
    "modules" => 12,
    "category" => ['Level' => 'Beginner', 'Length' => '8 weeks'],
  ],
  [
    "title" => 'Database Systems',
    "description" => 'Design relational schemas, write SQL queries and understand normalisation.',
    "img" => 'images/database.jpg',
    "alt" => 'Illustration of three stacked database cylinders',
    "modules" => 10,
    "category" => ['Level' => 'Intermediate', 'Length' => '6 weeks'],
  ],
  [
    "title" => 'Computational Mathematics',
    "description" => 'Functions, matrices, sequences and the maths behind algorithms.',
    "img" => 'images/maths.jpg',
    "alt" => 'Illustration of a curved graph of y equals x squared on axes',
    "modules" => 8,
    "category" => ['Level' => 'Intermediate', 'Length' => '10 weeks'],
  ],
  [
    "title" => 'Web Development with HTML &amp; CSS',
    "description" => 'Semantic markup, Flexbox, Grid and responsive design from scratch.',
    "img" => 'images/webdev.jpg',
    "alt" => 'Illustration of a web page layout inside a browser window',
    "modules" => 9,
    "category" => ['Level' => 'Beginner', 'Length' => '6 weeks'],
  ],
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="LearnHub - a student learning resource platform with courses, study materials, tutorials and announcements.">
  <title>LearnHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <span class="logo" aria-hidden="true">LH</span>
      <div>
        <h1>LearnHub</h1>
        <p class="tagline">Your one-stop student learning resource platform</p>
      </div>
    </div>

    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#multimedia">Multimedia</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main class="layout">

    <div class="content">

      <section id="home" class="hero">
        <figure class="hero-figure">
          <img src="images/hero.jpg" alt="Three illustrated students sitting together under the words Learn, Practise, Grow">
          <figcaption>Learning is better together: join study groups across every module.</figcaption>
        </figure>
        <div class="hero-text">
          <h2>Welcome to LearnHub</h2>
          <p>LearnHub brings lecture notes, tutorials, videos and practice exercises together in one place so that you can spend less time searching and more time learning.</p>
          <p>Pick a course below, browse the study materials, or watch the introduction video to get started.</p>
          <a class="btn" href="#courses">Explore Courses</a>
        </div>
      </section>

      <section id="courses">
        <h2>Featured Courses</h2>
        <div class="card-grid">
          <?php foreach ($courses as $course): ?>
          <article class="card">
            <img src="<?= $course['img'] ?>" alt="<?= $course['alt'] ?>">
            <div class="card-body">
              <h3><?= $course['title'] ?></h3>
              <p><?= $course['description'] ?></p>
              <ul>
                <li><?= $course['modules'] ?> modules</li>
                <li>Level: <?= $course['category']['Level'] ?></li>
              </ul>
              <a href="#tutorials">View tutorials &rarr;</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course['img'] ?>" alt="<?= $course['alt'] ?>">
            <div class="card-body">
              <h3><?= $course['title'] ?></h3>
              <p><?= $course['description'] ?></p>
              <ul>
                <li><?= $course['modules'] ?> modules</li>
                <li>Level: <?= $course['category']['Level'] ?></li>
              </ul>
              <a href="#tutorials">View tutorials &rarr;</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="materials">
        <h2>Study Materials</h2>
        <div class="materials">
          <figure class="materials-figure">
            <img src="images/library.jpg" alt="Illustration of an open book with lined pages">
            <figcaption>The LearnHub library holds notes, slides and past papers.</figcaption>
          </figure>
          <div class="materials-list">
            <h3>Resource Library</h3>
            <ol>
              <li><a href="#materials">Lecture notes (PDF)</a> &ndash; weekly summaries for each module</li>
              <li><a href="#materials">Practice worksheets</a> &ndash; exercises with worked solutions</li>
              <li><a href="#materials">Past papers</a> &ndash; previous exams to test yourself</li>
              <li><a href="#materials">Cheat sheets</a> &ndash; one-page revision guides</li>
              <li><a href="#materials">Reading list</a> &ndash; recommended books and articles</li>
            </ol>
            <h3>Quick Links</h3>
            <ul>
              <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
              <li><a href="https://docs.oracle.com/javase/tutorial/" target="_blank" rel="noopener">Java Tutorials</a></li>
              <li><a href="https://www.w3schools.com/sql/" target="_blank" rel="noopener">SQL Reference</a></li>
            </ul>
          </div>
        </div>
      </section>

      <section id="multimedia">
        <h2>Multimedia Learning</h2>
        <div class="media-row">
          <article class="media-item">
            <h3>Platform Introduction</h3>
            <video controls poster="images/video-poster.jpg" preload="metadata">
              <source src="media/intro.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
            <p>A short walkthrough of how to use LearnHub.</p>
          </article>
          <article class="media-item">
            <h3>Focus Music</h3>
            <img src="images/library.jpg" alt="Open book illustration representing quiet study time" class="media-thumb">
            <audio controls preload="none">
              <source src="media/focus-music.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <p>Calm background tones to help you concentrate while studying.</p>
          </article>
        </div>
      </section>

      <section id="tutorials">
        <h2>Latest Tutorials</h2>
        <article class="tutorial">
          <h3>Understanding Flexbox and Grid</h3>
          <p>Flexbox arranges items along one axis, while Grid controls rows and columns together. Use Flexbox for navigation bars and card groups, and Grid for full page layouts.</p>
        </article>
        <article class="tutorial">
          <h3>Writing Your First SQL Query</h3>
          <p>Start with <code>SELECT</code> to choose columns, <code>FROM</code> to pick a table, and <code>WHERE</code> to filter rows.</p>
        </article>
        <article class="tutorial">
          <h3>Classes and Objects in Java</h3>
          <p>A class is a blueprint; an object is an instance built from it. Learn constructors, fields, methods and encapsulation step by step.</p>
        </article>
      </section>

    </div>

    <aside class="sidebar" aria-label="Secondary information">
      <section class="widget">
        <h2>Announcements</h2>
        <ul>
          <li><strong>Week 1:</strong> Workshop submissions open.</li>
          <li><strong>Week 4:</strong> Database quiz released.</li>
          <li><strong>Week 8:</strong> Mid-term revision session.</li>
        </ul>
      </section>
      <section class="widget">
        <h2>Study Tips</h2>
        <ul>
          <li>Study in short, focused sessions.</li>
          <li>Practise by building small projects.</li>
          <li>Review notes within 24 hours.</li>
          <li>Ask questions early.</li>
        </ul>
      </section>
      <section class="widget">
        <h2>Categories</h2>
        <ul class="tags">
          <li>Programming</li>
          <li>Databases</li>
          <li>Mathematics</li>
          <li>Web</li>
          <li>Revision</li>
          <li>Exams</li>
        </ul>
      </section>
    </aside>

  </main>

  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section>
        <h2>LearnHub</h2>
        <p>Helping students learn smarter since 2026.</p>
      </section>
      <section>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#materials">Study Materials</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
        </ul>
      </section>
      <section>
        <h2>Contact</h2>
        <p>Email: <a href="mailto:support@learnhub.example">support@learnhub.example</a></p>
        <p>Open Mon&ndash;Fri, 9am&ndash;5pm</p>
      </section>
    </div>
    <p class="copyright">&copy; 2026 LearnHub. Built with HTML and CSS.</p>
  </footer>

</body>
</html>