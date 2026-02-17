<?php 

if (!empty($_SESSION['user'])) {
    renderView('my-courses');
} else {
    header('Location: /login');
    exit();
}
