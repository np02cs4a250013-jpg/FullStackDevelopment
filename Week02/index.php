<?php
  require_once 'functions.php';
  require_once 'functions.php'; // Task 5 test: loading twice causes no error with require_once

  $featuredCourses = [
    [
      "title" => "Web Development",
      "description" => "HTML, CSS and the basics of building websites.",
      "image" => "https://images.pexels.com/photos/1181244/pexels-photo-1181244.jpeg?cs=srgb&dl=pexels-divinetechygirl-1181244.jpg&fm=jpg",
      "alt" => "Laptop showing website code",
      "category" => ["Level" => "Beginner", "Length" => 6]
    ],
    [
      "title" => "Mathematics",
      "description" => "Algebra, geometry and problem solving.",
      "image" => "https://cdn.pixabay.com/photo/2020/12/24/13/42/math-images-5857406_960_720.jpg",
      "alt" => "Math equations on a blackboard",
      "category" => ["Level" => "Intermediate", "Length" => 8]
    ],
    [
      "title" => "Science",
      "description" => "Physics, chemistry and biology made simple.",
      "image" => "https://www.bing.com/th/id/OIP.9WVWnU6kxres3aGSUEzaDAHaE8?w=193&h=135&c=8&rs=1&qlt=90&o=6&dpr=1.3&pid=ImgAns&rm=2",
      "alt" => "Science lab flasks and test tubes",
      "category" => ["Level" => "Intermediate", "Length" => 10]
    ],
    [
      "title" => "English",
      "description" => "Grammar, writing and reading skills.",
      "image" => "https://www.bing.com/th/id/OIP.DJp5ClF5DIFYD6Ta-8SFkgHaE8?w=193&h=135&c=8&rs=1&qlt=90&o=6&dpr=1.3&pid=ImgAns&rm=2",
      "alt" => "Open books and a notebook",
      "category" => ["Level" => "Beginner", "Length" => 4]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>StudyNest - Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>StudyNest</h1>
    <p>Free notes, tutorials and study tools for students</p>
  </header>

  <nav>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#beginner">Beginner</a></li>
      <li><a href="#media">Lessons</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <div class="layout">
    <main>

      <section id="home" class="hero">
        <article>
          <h2>Learn at your own pace</h2>
          <p>StudyNest brings together course notes, video lessons and practice material in one place. Pick a subject and start studying.</p>
          <a class="btn" href="#courses">Browse courses</a>
        </article>
        <figure>
          <img src="https://th.bing.com/th/id/OIP.OBVKc1GOedTqI8RGEMa9RQHaEI?w=301&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="Students studying together at a library table">
          <figcaption>Study groups meet every Friday in the library.</figcaption>
        </figure>
      </section>

      <section id="courses">
        <h2>Popular Courses</h2>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
              <a href="#">View course</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
              <a href="#">View course</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <?php echo "<p class=\"total\">Total study time: " . $totalWeeks . " weeks</p>"; ?>
      </section>

      <section id="media">
        <h2>Watch and Listen</h2>
        <div class="media">
          <figure>
            <video controls poster="https://picsum.photos/seed/video/600/340">
              <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <figcaption>Video lesson: Introduction to study planning</figcaption>
          </figure>
          <figure>
            <audio controls>
              <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
              Your browser does not support the audio tag.
            </audio>
            <figcaption>Audio note: Revision tips for exams</figcaption>
          </figure>
        </div>
      </section>

      <section id="resources">
        <h2>Study Resources</h2>
        <ul class="resource-list">
          <li><a href="#">Past exam papers (PDF)</a></li>
          <li><a href="#">Cheat sheets and summaries</a></li>
          <li><a href="#">Weekly practice quizzes</a></li>
          <li><a href="#">Recommended reading list</a></li>
          <li><a href="#">Scholarship and career guides</a></li>
          <li><a href="#">Online dictionary and tools</a></li>
        </ul>
      </section>

    </main>

    <aside>
      <section>
        <h3>Announcements</h3>
        <ul>
          <li>Mid-term revision starts 5 Dec</li>
          <li>New Science notes added</li>
          <li>Library open till 8 pm</li>
        </ul>
      </section>
      <section>
        <h3>Study Tips</h3>
        <ol>
          <li>Set small daily goals</li>
          <li>Take a break every hour</li>
          <li>Teach what you learn</li>
        </ol>
      </section>
      <section>
        <h3>Useful Links</h3>
        <ul>
          <li><a href="#">Student portal</a></li>
          <li><a href="#">Timetable</a></li>
          <li><a href="#">Help desk</a></li>
        </ul>
      </section>
    </aside>
  </div>

  <footer id="contact">
    <section>
      <h4>StudyNest</h4>
      <p>Helping students learn better since 2026.</p>
    </section>
    <section>
      <h4>Contact</h4>
      <p>hello@studynest.example<br>Biratnagar, Nepal</p>
    </section>
    <section>
      <h4>Quick Links</h4>
      <p><a href="#courses">Courses</a> | <a href="#resources">Resources</a></p>
    </section>
    <p class="copy">&copy; 2026 StudyNest. All rights reserved.</p>
  </footer>

</body>
</html>