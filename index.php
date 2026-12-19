<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

// ---- Part 2, section 5: search, filter and pagination ----
$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.level_id = :filter';   // FilterColumn = level_id
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM course c INNER JOIN level l ON c.level_id = l.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image, c.alt, c.length_weeks, l.level_name'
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

// Options for the level filter
$levels = $pdo->query('SELECT level_id, level_name FROM level ORDER BY level_id')->fetchAll();

// ---- Week 2/3 sections now fed from the database (not affected by paging) ----
$allCourses = $pdo->query(
    'SELECT c.title, c.length_weeks, l.level_name, c.description, c.image, c.alt
     FROM course c INNER JOIN level l ON c.level_id = l.level_id
     ORDER BY c.course_id'
)->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);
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

            <a class="add-link" href="add.php">+ Add a course</a>

            <form method="get" action="index.php" class="search-form">
                <label for="q">Search</label>
                <input type="search" id="q" name="q" placeholder="Search by title"
                       value="<?= e($search) ?>">

                <label for="filter">Level</label>
                <select id="filter" name="filter">
                    <option value="">All levels</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= e($level["level_id"]) ?>"
                            <?= (string) $level["level_id"] === $filter ? 'selected' : '' ?>>
                            <?= e($level["level_name"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Search</button>
                <a href="index.php">Reset</a>
            </form>

            <p class="result-count"><?= $totalRecords ?> course<?= $totalRecords === 1 ? '' : 's' ?> found</p>

            <?php foreach ($rows as $course): ?>
                <article class="course">
                    <?php if ($src = courseImageSrc($course["image"])): ?>
                        <img src="<?= e($src) ?>" alt="<?= e($course["alt"] ?: $course["title"]) ?>">
                    <?php endif; ?>
                    <h3><?= e($course["title"]) ?></h3>
                    <p><?= e($course["level_name"]) ?>, <?= e(formatDuration($course["length_weeks"])) ?></p>
                    <p><?= e($course["description"]) ?></p>
                    <p class="actions">
                        <a href="edit.php?id=<?= (int) $course["course_id"] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $course["course_id"] ?>">Delete</a>
                    </p>
                </article>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <p>No courses match your search.</p>
            <?php endif; ?>

            <div class="pagination">
                <?php
                for ($i = 1; $i <= $totalPages; $i++) {
                    $linkParams = ['page' => $i];

                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }

                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }

                    $url = 'index.php?' . http_build_query($linkParams);

                    if ($i === $page) {
                        echo '<span class="current">' . $i . '</span> ';
                    } else {
                        echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                    }
                }
                ?>
            </div>
        </section>

        <section id="beginner-courses">
            <h2>Beginner courses</h2>

            <?php foreach ($beginnerCourses as $course): ?>
                <article class="course">
                    <?php if ($src = courseImageSrc($course["image"])): ?>
                        <img src="<?= e($src) ?>" alt="<?= e($course["alt"] ?: $course["title"]) ?>">
                    <?php endif; ?>
                    <h3><?= e($course["title"]) ?></h3>
                    <p><?= e($course["level_name"]) ?>, <?= e(formatDuration($course["length_weeks"])) ?></p>
                    <p><?= e($course["description"]) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section id="course-glance">
            <h2>Course at a glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= e($summary) ?></li>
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
