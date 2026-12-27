<?php
// functions.php: functions only (no HTML, no data, no page output)

// 6 -> "6 weeks", 1 -> "1 week"
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keep only the courses at one level (rows come from the database)
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["level_name"] === $level
    );
}

// Build the "Title (Length)" lines
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration((int) $course["length_weeks"]) . ")",
        $courses
    );
}

// Add up all the course lengths
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["length_weeks"],
        0
    );
}

// Escape a value before printing it in HTML
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Image path for a card: a stored path like images/HTML.png is used as it is,
// a plain file name (an upload) is looked up in uploads/
function imageSrc($image) {
    return strpos($image, '/') !== false ? $image : 'uploads/' . rawurlencode($image);
}

// Check the course form. Returns a list of error messages (empty = valid).
function validateCourse($v, $levelIds) {
    $errors = [];

    if ($v['title'] === '' || mb_strlen($v['title']) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($v['description'] === '' || mb_strlen($v['description']) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }

    $level = filter_var($v['level_id'], FILTER_VALIDATE_INT);
    if ($level === false || !in_array($level, $levelIds, true)) {
        $errors[] = 'Choose a valid level.';
    }

    $weeks = filter_var($v['length_weeks'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52],
    ]);
    if ($weeks === false) {
        $errors[] = 'Length must be a whole number of weeks from 1 to 52.';
    }

    if ($v['link'] !== '') {
        if (mb_strlen($v['link']) > 255
            || !preg_match('#^https?://#i', $v['link'])
            || filter_var($v['link'], FILTER_VALIDATE_URL) === false) {
            $errors[] = 'Link must be a full web address starting with http:// or https://.';
        }
    }
    if (mb_strlen($v['link_text']) > 60) {
        $errors[] = 'Link text must be 60 characters or fewer.';
    }

    return $errors;
}