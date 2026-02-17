<?php

$_SESSION['user'] ??= null;

if (!empty($_SESSION['user'])) {
    renderView('home', [
        'message' => 'Welcome back, ' . htmlspecialchars($_SESSION['user']['username'])
    ]);
    exit();

} else {
    header('Location: /login');
    exit();
}
