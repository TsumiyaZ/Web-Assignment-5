<?php

if (!empty($_SESSION['user'])) {
    $enrollmentId = $_GET['enrollment_id'] ?? null;
    if ($enrollmentId) {
        deleteEnrollmentById($enrollmentId);
        header('Location: /my-courses');
        exit();
    }
} else {
    header('Location: /login');
    exit();
}
