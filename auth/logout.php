<?php
require_once "../includes/auth_check.php";

$_SESSION = [];
session_destroy();

redirect('auth/login.php');