<?php

// Return "1 week" for one week and "6 weeks" for six weeks.
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keep only courses that match the requested level (array_filter).
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Create a list such as "HTML and CSS (5 weeks)" (array_map).
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" .
            formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );
}

// Add the length of every course together (array_reduce).
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
