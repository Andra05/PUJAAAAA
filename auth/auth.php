<?php
session_start();

function require_login() {
    if (!isset($_SESSION['user'])) {
        header("Location: auth/login.php");
        exit();
    }
}
?>
