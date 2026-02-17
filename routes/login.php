<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = checkLogin($email, $password);

    if ($user) {
        
        $_SESSION['user'] = [
            'id' => $user['student_id'],
            'username' => $user['first_name'] . ' ' . $user['last_name'],
            'email' => $user['email']
        ];

        header('location: /home');
        exit;
    } else {
        renderView('login', [
            'error' => 'Invalid email or password.'
        ]);
        exit;
    }

} else {
    renderView('login');
}

