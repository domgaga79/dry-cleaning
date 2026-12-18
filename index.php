<?php
require_once __DIR__ . '/includes/auth.php';
redirect(isLogged() ? 'dashboard.php' : 'login.php');
