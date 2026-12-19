<?php

// Escape any value before printing it in HTML (data now comes from the database).
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// The database returns length_weeks as a number; (int) keeps the === check safe.
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Rows are now flat database rows: ["title", "level_name", "length_weeks", ...]
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["level_name"] === $level
    );
}

function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["length_weeks"]) . ")",
        $courses
    );
}

function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["length_weeks"],
        0
    );
}

// Seed rows store a path like "images/web.svg".
// Uploaded files (Part 2) store only a filename like "9f3a...c1.jpg" kept in uploads/.
function courseImageSrc($image) {
    if ($image === null || $image === '') {
        return null;
    }
    return strpos($image, '/') !== false ? $image : 'uploads/' . rawurlencode($image);
}
