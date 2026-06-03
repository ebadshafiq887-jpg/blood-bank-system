<?php
require_once '../includes/auth.php';
unset($_SESSION['admin_id'], $_SESSION['admin_email']);
redirect('../login.php');
