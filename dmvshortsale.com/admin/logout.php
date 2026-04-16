<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Auth.php';

Auth::logout();
header('Location: login.php');
exit;
