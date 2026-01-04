<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}


function restrictToAdmin() {
    if (!isset($_SESSION['peran']) || $_SESSION['peran'] !== 'Admin') {
       
        header("Location: peserta.php");
        exit();
    }
}


function restrictToPeserta() {
    if (!isset($_SESSION['peran']) || $_SESSION['peran'] !== 'Peserta') {
       
        header("Location: dashbooard.php");
        exit();
    }
}
?>