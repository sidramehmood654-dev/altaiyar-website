<?php
require_once __DIR__ . '/../includes/config.php';
$_SESSION = [];
session_destroy();
session_start();
redirect('/admin/index.php');
