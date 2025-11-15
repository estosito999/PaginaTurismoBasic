<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require __DIR__.'/config/url.php';
session_unset();
session_destroy();
header("Location: " . url('index.php'));
exit;
