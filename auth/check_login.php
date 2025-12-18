<?php
session_start();

header('Content-Type: text/plain');

if (isset($_SESSION['user'])) {
    echo 'true';
} else {
    echo 'false';
}
