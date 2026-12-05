<?php
    require_once 'functions.php';
    require_once 'functions.php';

    $featuredCourses = [
        [
            "title" => "Web Development",
            "description" => "Learn how websites are structured with HTML and styled with CSS.",
            "image" => "images/web.svg",
            "alt" => "HTML and CSS code banner",
            "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
        ],
        [
            "title" => "Programming Basics",
            "description" => "Understand variables, conditions, loops and problem-solving.",
            "image" => "images/programming.svg",
            "alt" => "Code braces banner",
            "category" => ["Level" => "Beginner", "Length" => "8 weeks"]
        ],
        [
            "title" => "Computer Networking",
            "description" => "Discover IP addresses, networks, subnetting and the internet.",
            "image" => "images/networking.svg",
            "alt" => "Network banner",
            "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
        ],
        [
            "title" => "Database Fundamentals",
            "description" => "Design tables and write SQL queries to store and retrieve data.",
            "image" => "images/database.svg",
            "alt" => "Database banner",
            "category" => ["Level" => "Intermediate", "Length" => "7 weeks"]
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
    <title>StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>StudyHub</h1>
        <p>Your gateway to smarter learning.</p>
    </header>

    <nav>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#study-tips">Study tips</a></li>
            <li><a href="#about">About</a></li>
        </ul>
    </nav>

    <main>
        <section id="home">
            <h2>Make learning work for you.</h2>
            <p>Explore clear guides, useful study materials and beginner-friendly tutorials.</p>
        </section>

        <section id="courses">
            <h2>Popular subjects</h2>

            <?php foreach ($featuredCourses as $course): ?>
                <article class="course">
                    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["category"]["Level"] ?>, <?= $course["category"]["Length"] ?></p>
                    <p><?= $course["description"] ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section id="beginner-courses">
            <h2>Beginner courses</h2>

            <?php foreach ($beginnerCourses as $course): ?>
                <article class="course">
                    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["category"]["Level"] ?>, <?= $course["category"]["Length"] ?></p>
                    <p><?= $course["description"] ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section id="course-glance">
            <h2>Course at a glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
        </section>

        <section id="resources">
            <h2>Featured resources</h2>

            <article>
                <h3>HTML semantic elements</h3>
                <p>Learn how header, main, section, article and footer organise a webpage.</p>
                <a href="https://developer.mozilla.org/en-US/docs/Glossary/Semantics#semantics_in_html">Read guide</a>
            </article>

            <article>
                <h3>CSS layout fundamentals</h3>
                <p>Explore the box model, Flexbox and Grid to create page layouts.</p>
                <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout">Read guide</a>
            </article>

            <article>
                <h3>Build a consistent study routine</h3>
                <p>Break a large topic into small, manageable learning sessions.</p>
                <a href="#study-tips">View study tips</a>
            </article>
        </section>

        <section id="study-tips">
            <h2>Study smarter</h2>
            <ol>
                <li><strong>Set a small goal:</strong> Choose one topic per session.</li>
                <li><strong>Practise actively:</strong> Try examples instead of only rereading notes.</li>
                <li><strong>Take short breaks:</strong> Pause regularly to refresh your attention.</li>
                <li><strong>Review your progress:</strong> Return to difficult topics and test yourself.</li>
            </ol>
        </section>

        <section id="about">
            <h2>About</h2>
            <p>StudyHub is a sample student resource platform. Keep exploring, practise regularly and ask questions.</p>
        </section>
    </main>

    <aside>
        <h2>Learning checklist</h2>
        <p><strong>This week:</strong> HTML structure practice</p>
        <p><strong>Next step:</strong> CSS styling practice</p>
        <blockquote>Small steps every day lead to big progress.</blockquote>
    </aside>

    <footer>
        <p>© 2026 Workshop1.</p>
    </footer>

</body>
</html>