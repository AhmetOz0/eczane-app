<?php
require_once '../includes/functions.php';
session_destroy();
header('Location: /eczane/login.php');
exit;