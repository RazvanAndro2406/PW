<?php
session_start();
if (!isset($_SESSION['loggedin'])) { exit; }

$currentUser = $_SESSION['username'];

try {
    $pdo = new PDO('sqlite:imdb_profile.sqlite');
    
    // 1. Căutăm poza utilizatorului logat
    $stmt = $pdo->prepare("SELECT poza_cale FROM profil_fan WHERE username_owner = ?");
    $stmt->execute([$currentUser]);
    $profil = $stmt->fetch();

    if ($profil && !empty($profil['poza_cale'])) {
        // 2. Ștergem fizic
        if (file_exists($profil['poza_cale'])) {
            unlink($profil['poza_cale']);
        }

        // 3. Ștergem din baza de date
        $update = $pdo->prepare("UPDATE profil_fan SET poza_cale = NULL WHERE username_owner = ?");
        $update->execute([$currentUser]);
    }

    header("Location: christopher_nolan.php");
    exit;
} catch (PDOException $e) {
    die($e->getMessage());
}
?>