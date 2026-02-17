<?php

function getEnrollmentsByStudentId($student_id) {
    $conn = getConnection();
    $sql = 'SELECT * FROM enrollment 
            JOIN courses ON enrollment.course_id = courses.course_id
            JOIN students ON enrollment.student_id = students.student_id
            WHERE enrollment.student_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $student_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function deleteEnrollmentById($enrollment_id) {
    $conn = getConnection();
    $sql = 'DELETE FROM enrollment WHERE enrollment_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $enrollment_id);
    return $stmt->execute();
}

function insertEnrollment($student_id, $course_id) {
    $conn = getConnection();
    $sql = 'INSERT INTO enrollment (student_id, course_id, enrollment_date) VALUES (?, ?, NOW())';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $student_id, $course_id);
    return $stmt->execute();
}

function checkEnrollment($student_id, $course_id) {
    $conn = getConnection();
    $sql = 'SELECT * FROM enrollment 
            JOIN courses ON enrollment.course_id = courses.course_id 
            JOIN students ON enrollment.student_id = students.student_id
            WHERE enrollment.student_id = ? AND enrollment.course_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $student_id, $course_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}