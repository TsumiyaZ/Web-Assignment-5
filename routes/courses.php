<?php


if (!empty($_SESSION['user'])) {
    $courses = getAllCourses();
    renderView('courses', ['courses' => $courses]);
} else {
    header('Location: /login');
    exit();
}
