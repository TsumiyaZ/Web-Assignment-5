<?php

if (!empty($_SESSION['user'])) {
    $courseId = $_GET['course_id'] ?? null;
    if ($courseId) {
        $course = getCourseById($courseId);
        $existingEnrollment = checkEnrollment($_SESSION['user']['id'], $courseId);
        print_r($existingEnrollment);
        if (!$existingEnrollment) {
            insertEnrollment($_SESSION['user']['id'], $courseId);
        }
        header('Location: /courses');
        exit();
    }
} else {
    header('Location: /login');
    exit();
}