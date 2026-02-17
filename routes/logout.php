<?php
// Session already started in public/index.php
$_SESSION = [];
session_destroy();

renderView('login', ['message' => 'You have been logged out.']);
exit;