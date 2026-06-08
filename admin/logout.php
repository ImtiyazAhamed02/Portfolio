<?php
/**
 * Admin Logout
 */
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';

Auth::logout();
redirect(BASE_URL . '/admin/login.php');
