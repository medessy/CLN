<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
session_unset();
session_destroy();
redirect('/login.php');
