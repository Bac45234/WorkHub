<?php
$lifetime = 60 * 60 * 24 * 30;
session_set_cookie_params($lifetime);

ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);

session_start();
?>