<?php
// config.php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "klinik_apotek";

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}
session_start();

function is_logged_in(){
    return isset($_SESSION['user']);
}
function require_login(){
    if(!is_logged_in()){
        header('Location: login.php'); exit;
    }
}
function is_admin(){
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}
?>
