<?php

function getAllCourses() {
    $conn = getConnection();
    $sql = 'SELECT * FROM courses';
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getCourseById($course_id) {
    $conn = getConnection();
    $sql = 'SELECT * FROM courses WHERE course_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $course_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
