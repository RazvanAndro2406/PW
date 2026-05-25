<?php
session_start();

// Verificăm securitatea
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    die("Acces neautorizat.");
}

try {
    $pdo = new PDO('sqlite:imdb_profile.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $currentUser = $_SESSION['username']; // Luăm numele celui logat din sesiune
    $poza_noua_cale = null;

    // A. LOGICA DE UPLOAD
    if (isset($_FILES['poza']) && $_FILES['poza']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }

        $extensie = strtolower(pathinfo($_FILES['poza']['name'], PATHINFO_EXTENSION));
        $extensii_permise = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($extensie, $extensii_permise)) {
            $nume_fisier_unic = time() . '_' . $currentUser . '.' . $extensie;
            $destinatie = $upload_dir . $nume_fisier_unic;

            if (move_uploaded_file($_FILES['poza']['tmp_name'], $destinatie)) {
                $poza_noua_cale = $destinatie;
                
                // Ștergem poza VECHE a acestui utilizator de pe server
                $stmt_vechi = $pdo->prepare("SELECT poza_cale FROM profil_fan WHERE username_owner = ?");
                $stmt_vechi->execute([$currentUser]);
                $vechi = $stmt_vechi->fetch();
                if ($vechi && !empty($vechi['poza_cale']) && file_exists($vechi['poza_cale'])) {
                    unlink($vechi['poza_cale']);
                }
            }
        }
    }

    //A. LOGICA DE UPLOAD (VERSIUNE VULNERABILĂ) Unrestricted File Upload:
    // if (isset($_FILES['poza']) && $_FILES['poza']['error'] === UPLOAD_ERR_OK) {
    //     $upload_dir = 'uploads/'; //
    //     if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); } //

    //     // --- 1. SCHIMBARE CRUCIALĂ: Păstrăm numele original al fișierului trimis de utilizator
    //     // Eliminăm complet array-ul de $extensii_permise și verificarea in_array()
    //     $nume_original = $_FILES['poza']['name'];
    //     $destinatie = $upload_dir . $nume_original;

    //     // --- 2. SCHIMBARE: Mutăm fișierul direct, indiferent dacă este imagine sau script PHP
    //     if (move_uploaded_file($_FILES['poza']['tmp_name'], $destinatie)) {
    //         $poza_noua_cale = $destinatie;
            
    //         // Ștergem poza VECHE a acestui utilizator de pe server
    //         $stmt_vechi = $pdo->prepare("SELECT poza_cale FROM profil_fan WHERE username_owner = ?"); //
    //         $stmt_vechi->execute([$currentUser]); //
    //         $vechi = $stmt_vechi->fetch(); //
    //         if ($vechi && !empty($vechi['poza_cale']) && file_exists($vechi['poza_cale'])) { //
    //             unlink($vechi['poza_cale']); //
    //         }
    //     }
    // }

    $nume = $_POST['nume'] ?? '';
    $nr_filme = $_POST['nr_filme'] ?? 0;
    $film_pref = $_POST['film'] ?? '';
    $mesaj = $_POST['mesaj'] ?? '';

    if ($poza_noua_cale) {
        // Dacă am urcat o poză, updatăm și calea
        $sql = "UPDATE profil_fan SET nume=?, nr_filme=?, film_pref=?, mesaj=?, poza_cale=? WHERE username_owner=?";
        $params = [$nume, $nr_filme, $film_pref, $mesaj, $poza_noua_cale, $currentUser];
    } else {
        // Dacă nu, updatăm doar textul
        $sql = "UPDATE profil_fan SET nume=?, nr_filme=?, film_pref=?, mesaj=? WHERE username_owner=?";
        $params = [$nume, $nr_filme, $film_pref, $mesaj, $currentUser];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header("Location: christopher_nolan.php");
    exit;

} catch (PDOException $e) {
    die("Eroare la salvare: " . $e->getMessage());
}
?>