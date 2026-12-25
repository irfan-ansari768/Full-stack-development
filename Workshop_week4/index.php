<?php
require __DIR__ . '/connect.php';

function e($value): string
{
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 2;
$where = [];
$params = [];

if ($search !== '') {
  $where[] = 'resource_title LIKE :search';
  $params['search'] = '%' . $search . '%';
}

// Filter by the real course_id column. The special value "none" finds
// resources that are not linked to a course.
if ($filter === 'none') {
  $where[] = 'course_id IS NULL';
} elseif ($filter !== '') {
  $courseFilter = filter_var($filter, FILTER_VALIDATE_INT);
  if ($courseFilter !== false && $courseFilter > 0) {
    $where[] = 'course_id = :filter';
    $params['filter'] = $courseFilter;
  } else {
    $filter = '';
  }
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$count = $pdo->prepare('SELECT COUNT(*) FROM Resources' . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT resource_id, resource_title, description, resource_link, course_id, MainImage
        FROM Resources' . $whereSql . '
        ORDER BY resource_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value, $key === 'filter' ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$dbResources = $stmt->fetchAll();

// Keep the original card layout, mapping it to the Resources table columns.
$featuredCourses = [];
foreach ($dbResources as $row) {
  $featuredCourses[] = [
    'id' => (int) $row['resource_id'],
    'title' => $row['resource_title'],
    'description' => $row['description'] ?? '',
    'image' => !empty($row['MainImage']) ? 'uploads/' . rawurlencode($row['MainImage']) : '',
    'alt' => $row['resource_title'],
    'course_id' => $row['course_id'],
    'link' => $row['resource_link'] ?? ''
  ];
}

$courseIdsStmt = $pdo->query('SELECT DISTINCT course_id FROM Resources WHERE course_id IS NOT NULL ORDER BY course_id');
$courseIds = $courseIdsStmt->fetchAll(PDO::FETCH_COLUMN);
$linkedResources = array_values(array_filter($featuredCourses, fn($resource) => $resource['course_id'] !== null));
$resourceSummaries = array_map(fn($resource) => $resource['title'], $featuredCourses);
$totalResources = count($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hamro Learning School</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="workshop1.css">
  <link rel="stylesheet" href="workshop-additions.css">
  <link rel="icon" href="logo1.png">
</head>

<body>

  <!-- Header -->
  <header class="site-header" id="home">
    <div class="container header-content">
      <a class="logo" href="#home">HAMRO<span>Learning School</span></a>
      <p class="tagline">Learn today. Build tomorrow.</p>
    </div>
  </header>

  <!-- Navigation -->
  <nav class="navbar" aria-label="Main navigation">
    <div class="container nav-links">
      <a href="#home">Home</a>
      <a href="#courses">Courses</a>
      <a href="add.php">Add Resource</a>
      <a href="#resources">Resources</a>
      <a href="#tutorials">Tutorials</a>
      <a href="#announcements">Announcement</a>
      <a href="#contact">Contact</a>
    </div>
  </nav>

  <main class="container page-layout">
    <div class="main-contain">
      <!-- Welcome Section -->
      <section class="welcome" id="welcome">
        <div class="welcome-text">
          <p>Your learning journey starts from here</p>
          <h1>Learn. Discover. Grow.</h1>
          <p>Learning is a journey that brings us closer to our goals and aspirations. It is through learning that we
            acquire knowledge, develop skills, and grow as individuals.</p>
          <a class="primary-button" href="#courses">Explore Courses</a>
        </div>
        <figure class="welcome-image">
          <img
            src="https://images.pexels.com/photos/3184632/pexels-photo-3184632.jpeg?cs=srgb&amp;dl=pexels-fauxels-3184632.jpg&amp;fm=jpg"
            alt="Students working together in a group discussion">
          <figcaption>Group discussion is better when we learn together.</figcaption>
        </figure>
      </section>

      <!-- Courses Section: cards are generated from the PHP array -->
      <section class="course-section" id="courses">
        <div class="section-heading">
          <div>
            <p>START LEARNING</p>
            <h2>Our Learning Resources</h2>
          </div>
        </div>


        <form method="get" action="index.php" class="course-search">
          <input type="search" name="q" placeholder="Search resources" value="<?= e($search) ?>">
          <select name="filter">
            <option value="">All course IDs</option>
            <?php foreach ($courseIds as $courseId): ?>
              <option value="<?= (int) $courseId ?>" <?= (string) $filter === (string) $courseId ? 'selected' : '' ?>>Course
                ID <?= (int) $courseId ?></option>
            <?php endforeach; ?>
            <option value="none" <?= $filter === 'none' ? 'selected' : '' ?>>Not linked to a course</option>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <?php if (!$featuredCourses): ?>
          <p>No records found.</p><?php endif; ?>
        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="course-card">
              <?php if (!empty($course['image'])): ?>
                <img src="<?= e($course['image']) ?>" alt="<?= e($course['alt']) ?>">
              <?php else: ?>
                <div class="course-no-image">No image uploaded</div>
              <?php endif; ?>
              <div class="card-body">
                <span class="catagory">Learning Resource</span>
                <h3><?= e($course['title']) ?></h3>
                <p><?= e($course['description']) ?></p>
                <?php if ($course['course_id'] !== null): ?>
                  <p><strong>Course ID:</strong> <?= (int) $course['course_id'] ?></p>
                <?php else: ?>
                  <p><strong>Course:</strong> Not linked</p>
                <?php endif; ?>
                <?php if (!empty($course['link'])): ?>
                  <a href="<?= e($course['link']) ?>" target="_blank" rel="noopener noreferrer">Open Resource</a>
                <?php endif; ?>
                <p class="course-actions">
                  <a href="edit.php?id=<?= (int) $course['id'] ?>">Edit</a> |
                  <a href="delete.php?id=<?= (int) $course['id'] ?>">Delete</a>
                </p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <nav class="pagination" aria-label="Course pages">
          <?php for ($i = 1; $i <= $totalPages; $i++):
            $linkParams = ['page' => $i];
            if ($search !== '')
              $linkParams['q'] = $search;
            if ($filter !== '')
              $linkParams['filter'] = $filter;
            $url = 'index.php?' . http_build_query($linkParams);
            ?>
            <a href="<?= e($url) ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
          <?php endfor; ?>
        </nav>

      </section>

      <!-- Resources linked to a course -->
      <section class="content-section" id="beginner-courses">
        <div class="section-heading">
          <div>
            <p class="eyebrow">CONNECTED LEARNING MATERIALS</p>
            <h2>Resources Linked to a Course</h2>
          </div>
        </div>
        <div class="course-grid">
          <?php foreach ($linkedResources as $course): ?>
            <article class="course-card">
              <?php if (!empty($course['image'])): ?>
                <img src="<?= e($course['image']) ?>" alt="<?= e($course['alt']) ?>">
              <?php else: ?>
                <div class="course-no-image">No image uploaded</div>
              <?php endif; ?>
              <div class="card-body">
                <span class="catagory">Learning Resource</span>
                <h3><?= e($course['title']) ?></h3>
                <p><?= e($course['description']) ?></p>
                <p><strong>Course ID:</strong> <?= (int) $course['course_id'] ?></p>
                <?php if (!empty($course['link'])): ?>
                  <a href="<?= e($course['link']) ?>" target="_blank" rel="noopener noreferrer">Open Resource</a>
                <?php endif; ?>
                <p class="course-actions">
                  <a href="edit.php?id=<?= (int) $course['id'] ?>">Edit</a> |
                  <a href="delete.php?id=<?= (int) $course['id'] ?>">Delete</a>
                </p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Resource summary -->
      <section class="content-section" id="course-glance">
        <p class="eyebrow">QUICK RESOURCE LIST</p>
        <h2>Resources at a Glance</h2>
        <ul>
          <?php foreach ($resourceSummaries as $summary): ?>
            <li><?= e($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Resources shown on this page:</strong> <?= (int) $totalResources ?></p>
      </section>

      <!-- Study resources -->
      <section class="content-section" id="resources">
        <div class="section-heading">
          <div>
            <p class="eyebrow">USEFUL MATERIALS</p>
            <h2>Study Resources</h2>
          </div>
        </div>
        <div class="resource-list">
          <article class="resource-item">
            <div class="resource-icon"><i class="fa-solid fa-book"></i></div>
            <div>
              <h3>Programming Notes</h3>
              <p>Basic notes to help you understand programming concepts.</p>
            </div>
            <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">Open</a>
          </article>
          <article class="resource-item">
            <div class="resource-icon"><i class="fa-solid fa-laptop"></i></div>
            <div>
              <h3>Web Development Guide</h3>
              <p>Learn HTML, CSS and other web development technologies.</p>
            </div>
            <a href="https://www.w3schools.com/whatis/" target="_blank" rel="noopener noreferrer">Open</a>
          </article>
          <article class="resource-item">
            <div class="resource-icon"><i class="fa-regular fa-pen-to-square"></i></div>
            <div>
              <h3>Practice Exercises</h3>
              <p>Improve your skills by solving practical exercises.</p>
            </div>
            <a href="https://www.codechef.com/practice" target="_blank" rel="noopener noreferrer">Open</a>
          </article>
        </div>
      </section>

      <!-- Multimedia -->
      <section class="content-section" id="tutorials">
        <p class="eyebrow">WATCH AND LISTEN</p>
        <h2>Learning Multimedia</h2>
        <div class="media-grid">
          <article class="media-card">
            <h3>Video Tutorial</h3>
            <p>Watch this video and learn HTML and CSS.</p>
            <video width="300" controls>
              <source src="html video.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
          </article>
          <article class="media-card">
            <h3>Audio Learning</h3>
            <p>Use the audio player to listen to a simple learning audio.</p>
            <audio controls>
              <source src="Music.mpeg" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <p class="small-note">Audio Sample</p>
          </article>
        </div>
      </section>

      <!-- Announcements -->
      <section class="content-section" id="announcements">
        <p class="eyebrow">STAY UPDATED</p>
        <h2>Latest Announcement</h2>
        <article class="announcement">
          <span class="announcement-date">26 NOV 2026</span>
          <h3>Welcome to Hamro Learning School</h3>
          <p>Explore the platform and use the available learning materials to support your studies.</p>
        </article>
        <article class="announcement">
          <span class="announcement-date">STUDY TIPS</span>
          <h3>Make a study timetable</h3>
          <p>Set small learning goals and practise regularly to improve your understanding.</p>
        </article>
      </section>
    </div>

    <!-- Sidebar -->
    <aside class="sidebar">
      <section class="sidebar-box">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">Browse Courses</a></li>
          <li><a href="#beginner-courses">Resources Linked to a Course</a></li>
          <li><a href="#course-glance">Course at a Glance</a></li>
          <li><a href="#resources">Study Materials</a></li>
          <li><a href="#tutorials">Video and Audio</a></li>
          <li><a href="#announcements">Latest Updates</a></li>
        </ul>
      </section>
      <section class="sidebar-box">
        <h2>Learning Tips</h2>
        <ol>
          <li>Set a daily study goal.</li>
          <li>Take short notes.</li>
          <li>Practise what you learn.</li>
          <li>Revise regularly.</li>
        </ol>
      </section>
      <section class="sidebar-box quote-box">
        <h2>Daily Motivation</h2>
        <p>"The beautiful thing about learning is that nobody can take it away from you."</p>
        <span>Irfan Ansari</span>
      </section>
    </aside>
  </main>

  <!-- Footer -->
  <footer class="site-footer" id="contact">
    <div class="container footer-content">
      <div>
        <a class="logo footer-logo" href="#home">Learning<span>School</span></a>
        <p>A simple platform to support student learning.</p>
      </div>
      <div>
        <h2>Useful Links</h2>
        <a href="#courses">Courses</a>
        <a href="add.php">Add Resource</a>
        <a href="#resources">Resources</a>
        <a href="#tutorials">Tutorials</a>
      </div>
      <div>
        <h2>Contact</h2>
        <p>Email: hamrolearningschool@example.com</p>
        <p>Student Learning Resource Platform</p>
      </div>
    </div>
    <p class="copyright">&copy; 2026 Hamro Learning School.</p>
  </footer>
</body>

</html>