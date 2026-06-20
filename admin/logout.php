<?php
require_once __DIR__ . '/../includes/functions.php';
session_destroy();
redirect('/kk/admin/login.php');
