<?php
session_start();

// 1. Golim variabilele de sesiune
$_SESSION = array();

// 2. Distrugem sesiunea pe server
session_destroy();

// 3. Ștergem cookie-ul de "Remember Me" setându-i timpul de expirare în trecut
if (isset($_COOKIE['remember_user'])) {
    setcookie("remember_user", "", time() - 3600, "/");
}

// 4. Redirecționăm înapoi la login
header("Location: login.php");
exit;
?>