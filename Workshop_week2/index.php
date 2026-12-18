<?php
require_once 'functions.php';

// Course data: every course uses the same field names.
$featuredCourses = [
    [
        "title" => "Introduction to Programming",
        "description" => "Learn programming basics, variables, conditions and loops.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqJ7BK0BfrdwdCx1kJ9HPx6NLwUC0VUATl59WofpaiSpKOMWT67pp4_vg&s=10",
        "alt" => "Programming code displayed on a computer screen",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "HTML and CSS",
        "description" => "Learn how to create and style attractive web pages.",
        "image" => "https://jaro-website.s3.ap-south-1.amazonaws.com/wp-content/uploads/2026/03/Difference-Between-HTML-and-CSS-Simple-Explanation.webp",
        "alt" => "HTML and CSS web development illustration",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Computer Fundamentals",
        "description" => "Understand computer hardware, software and networks.",
        "image" => "https://upload.wikimedia.org/wikipedia/commons/0/0c/ENIAC-changing_a_tube_%28cropped%29.jpg",
        "alt" => "A historical computer being worked on",
        "category" => [
            "Name" => "Technology",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Learning Hub</title>
    <link rel="stylesheet" type="text/css" href="Workshop1.css">
</head>
<body>
    <header class="site-header" id="home">
        <div class="container header-content">
            <a class="logo" href="#home">Learn<span>Hub</span></a>
            <p class="tagline">Learn today. Build tomorrow.</p>
        </div>
    </header>

    <nav class="navbar" aria-label="Main navigation">
        <div class="container nav-links">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#announcements">Announcements</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>

    <main class="container page-layout">
        <div class="main-content">
            <a href="edit.php?id=<?= (int) $row['MainID'] ?>">Edit</a>
            <a href="delete.php?id=<?= (int) $row['MainID'] ?>">Delete</a>

            <!-- Welcome section -->
            <section class="welcome" id="welcome">
                <div class="welcome-text">
                    <p class="eyebrow">YOUR LEARNING JOURNEY STARTS HERE</p>
                    <h1>Discover. Learn. Grow.</h1>
                    <p>Welcome to LearnHub, a student learning resource platform. Explore useful courses, study materials and tutorials to improve your knowledge and skills.</p>
                    <a class="primary-button" href="#courses">Explore Courses</a>
                </div>
                <figure class="welcome_image">
                    <img
                        src="https://h5p.org/sites/default/files/h5p/content/410151/images/file-5c3d64e5b3c34.JPG"
                        alt="Students learning together">
                    <figcaption>Learning is better when we learn together.</figcaption>
                </figure>
            </section>

            <!-- Courses section: cards are generated from the PHP array -->
            <section class="content-section" id="courses">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">START LEARNING</p>
                        <h2>Popular Courses</h2>
                    </div>
                    <a href="#resources" class="text-link">View resources →</a>
                </div>

                <div class="course-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="course-card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <div class="card-body">
                                <span class="category">
                                    <?= htmlspecialchars($course["category"]["Name"]) ?>
                                </span>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <p>
                                    <strong>Level:</strong>
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    <br>
                                    <strong>Length:</strong>
                                    <?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?>
                                </p>
                                <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">
                                    Start learning →
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Beginner courses: array_filter through a reusable function -->
            <section class="content-section" id="beginner-courses">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">START WITH THE BASICS</p>
                        <h2>Beginner Courses</h2>
                    </div>
                </div>

                <div class="course-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="course-card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <div class="card-body">
                                <span class="category">
                                    <?= htmlspecialchars($course["category"]["Name"]) ?>
                                </span>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <p>
                                    <strong>Length:</strong>
                                    <?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Course summaries: array_map through a reusable function -->
            <section class="content-section" id="course-summary">
                <p class="eyebrow">QUICK OVERVIEW</p>
                <h2>Course at a Glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>

                <!-- Total study time: array_reduce through a reusable function -->
                <p><strong>Total study time:</strong> <?= $totalWeeks ?> weeks</p>
            </section>

            <!-- Study resources -->
            <section class="content-section" id="resources">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">USEFUL MATERIAL</p>
                        <h2>Study Resources</h2>
                    </div>
                </div>
                <div class="resource-list">
                    <article class="resource-item">
                        <div class="resource-icon">📘</div>
                        <div>
                            <h3>Programming Notes</h3>
                            <p>Basic notes to help you understand programming concepts.</p>
                        </div>
                    </article>

                    <article class="resource-item">
                        <div class="resource-icon">💻</div>
                        <div>
                            <h3>Web Development Guide</h3>
                            <p>Learn HTML, CSS and other web development technologies.</p>
                        </div>
                    </article>

                    <article class="resource-item">
                        <div class="resource-icon">📝</div>
                        <div>
                            <h3>Practice Exercises</h3>
                            <p>Improve your skills by solving practical exercises.</p>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Multimedia tutorial -->
            <section class="content-section" id="tutorials">
                <p class="eyebrow">WATCH AND LISTEN</p>
                <h2>Learning Multimedia</h2>
                <div class="media-grid">
                    <article class="media-card">
                        <h3>Video Tutorial</h3>
                        <p>Watch this sample video using the HTML5 video player.</p>
                        <video width="300" controls>
                            <source src="html video.mp4" type="video/mp4">
                            Your browser does not support the video element.
                        </video>
                    </article>

                    <article class="media-card">
                        <h3>Audio Learning</h3>
                        <audio controls>
                            <source src="Music.mpeg" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                        <p class="small-note">Sample audio demonstrates the HTML5 audio element.</p>
                    </article>
                </div>
            </section>

            <!-- Announcements -->
            <section class="content-section" id="announcements">
                <p class="eyebrow">STAY UPDATED</p>
                <h2>Latest Announcements</h2>
                <article class="announcement">
                    <span class="announcement-date">26 NOV 2026</span>
                    <h3>Welcome to LearnHub!</h3>
                    <p>Explore the platform and use the available learning materials to support your studies.</p>
                </article>
                <article class="announcement">
                    <span class="announcement-date">STUDY TIP</span>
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
                    <li><a href="#courses">Browse courses</a></li>
                    <li><a href="#beginner-courses">Beginner courses</a></li>
                    <li><a href="#resources">Study materials</a></li>
                    <li><a href="#tutorials">Video and audio</a></li>
                    <li><a href="#announcements">Latest updates</a></li>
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
                <p>“The beautiful thing about learning is that nobody can take it away from you.”</p>
                <span>— B. B. King</span>
            </section>
        </aside>
    </main>

    <!-- Footer -->
    <footer class="site-footer" id="contact">
        <div class="container footer-content">
            <div>
                <a class="logo footer-logo" href="#home">Learn<span>Hub</span></a>
                <p>A simple platform to support student learning.</p>
            </div>

            <div>
                <h2>Useful Links</h2>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#tutorials">Tutorials</a>
            </div>

            <div>
                <h2>Contact</h2>
                <p>Email: learnhub9823@example.com</p>
                <p>Student Learning Resource Platform</p>
            </div>
        </div>
        <p class="copyright">© 2026 MyLearningHub.</p>
    </footer>
</body>
</html>
