<?php
require_once __DIR__ . '/auth.php';

ht_admin_logout();
header('Location: login.php');
exit;

