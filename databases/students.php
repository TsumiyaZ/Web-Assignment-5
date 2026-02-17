<?php

function getStudentByEmail($email) {
    $conn = getConnection();
    $sql = 'SELECT * FROM students WHERE email = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    return $result = $stmt->get_result()->fetch_assoc();
}

function checkLogin($email, $password) {
    $student = getStudentByEmail($email);
    if ($student && password_verify($password, $student['password'])) {
        return $student;
    } else {
        return false;
    }

}