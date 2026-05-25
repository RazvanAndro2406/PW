<?php
session_start();
if (!isset($_SESSION['loggedin'])) { exit; }

//Asa e CORECT;daca vrei sa vezi vulnerabilitatea trebuie stearsa partea asta
// 2. IMPLEMENTARE PATCH ANTI-CSRF
// Verificăm dacă token-ul a fost trimis în URL și dacă coincide cu cel din sesiune
if (!isset($_GET['token']) || !hash_equals($_SESSION['csrf_token'], $_GET['token'])) {
    // Dacă atacatorul trimite o cerere de pe un site extern, el nu cunoaște token-ul, deci va fi blocat aici
    die("Eroare de securitate: Cerere invalidă sau posibil atac CSRF detectat!");
}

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