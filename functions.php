
<?php
function is_logged_in() {
    return isset($_SESSION['user']);
}
function is_admin() {
    return isset($_SESSION['user']) & $_SESSION['user']['role'] === 'admin';
}