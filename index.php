<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Computer Science",
        "description" => "Learn programming and web development.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400",
        "alt" => "Computer and programming workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Mathematics",
        "description" => "Learn numbers and problem solving.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400",
        "alt" => "Mathematical formulas",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "English",
        "description" => "Improve reading and writing skills.",
        "image" => "https://images.unsplash.com/photo-1517842645767-c639042777db?w=400",
        "alt" => "Notebook and pen for writing",
        "category" => [
            "Level" => "Beginner",
            "Length" => "3 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Learning Platform</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header id="home">
        <h1>LearnHub</h1>
        <p>Learn Today, Succeed Tomorrow</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>

    <main>
        <div class="content">

            <section>
                <h2>Welcome to LearnHub</h2>
                <p>
                    Welcome to our Student Learning Platform.
                    Find useful study materials and educational resources here.
                </p>

                <figure>
                    <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=600"
                         alt="Books in a library">
                    <figcaption>Books help us gain knowledge.</figcaption>
                </figure>
            </section>

            <section id="courses">
                <h2>Our Courses</h2>

                <div class="gallery">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article>
                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <p>Level: <?= htmlspecialchars($course["category"]["Level"]) ?></p>
                            <p>Length: <?= htmlspecialchars($course["category"]["Length"]) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section>
                <h2>Beginner Courses</h2>

                <div class="gallery">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article>
                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <p>Level: <?= htmlspecialchars($course["category"]["Level"]) ?></p>
                            <p>Length: <?= htmlspecialchars($course["category"]["Length"]) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section>
                <h2>Course at a Glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>

                <p>Total study time: <?= $totalWeeks ?> weeks</p>
            </section>

            <section id="resources">
                <h2>Study Resources</h2>

                <div class="resource">
                    <article>
                        <h3>1. HTML and CSS Tutorials</h3>
                        <p>Learn how to create websites using HTML and CSS.</p>
                        <a href="https://www.w3schools.com/html/">Start Learning</a>
                    </article>

                    <article>
                        <h3>2. Python Programming</h3>
                        <p>Learn Python basics, variables, loops and functions.</p>
                        <a href="https://www.python.org/about/gettingstarted/">Start Learning</a>
                    </article>

                    <article>
                        <h3>3. Mathematics Lessons</h3>
                        <p>Improve your mathematical knowledge and problem-solving skills.</p>
                        <a href="https://www.khanacademy.org/math">Start Learning</a>
                    </article>

                    <article>
                        <h3>4. Computer Science</h3>
                        <p>Explore computer systems, programming and technology.</p>
                        <a href="https://www.geeksforgeeks.org/">Start Learning</a>
                    </article>
                </div>
            </section>

            <section id="media">
                <h2>Learning Videos</h2>
                <video width="300" controls>
                    <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                            type="video/mp4">
                </video>

                <h2>Learning Audio</h2>
                <audio controls>
                    <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3"
                            type="audio/mpeg">
                </audio>
            </section>

        </div>

        <aside id="about">
            <h2>About Us</h2>
            <p>
                LearnHub provides students with useful educational
                materials and learning resources.
            </p>

            <h3>Study Tips</h3>
            <ul>
                <li>Study every day.</li>
                <li>Take short breaks.</li>
                <li>Practise regularly.</li>
                <li>Stay focused.</li>
            </ul>
        </aside>
    </main>

    <footer>
        <p>© 2026 LearnHub. All Rights Reserved.</p>
    </footer>

</body>
</html>
