<?php
session_start();

// Verificăm securitatea
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    die("Acces neautorizat.");
}

try {
    // Ne conectăm la SQLite
    $pdo = new PDO('sqlite:lab1/html5/imdb_profile.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $currentUser = $_SESSION['username'];

    // Preluăm datele specifice formularului din index.php
    $email = trim($_POST['email'] ?? '');
    $nume = trim($_POST['nume'] ?? '');
    $nr_filme = intval($_POST['nr_filme'] ?? 0);
    $mesaj = trim($_POST['mesaj'] ?? '');
    
    // Deoarece "genuri" este un select cu "multiple" (ține Ctrl apăsat), PHP îl primește ca Array.
    // Trebuie să îl transformăm într-un text (ex: "sf, horror, action") ca să-l salvăm în SQLite.
    $genuri_array = $_POST['genuri'] ?? [];
    $genuri_text = is_array($genuri_array) ? implode(", ", $genuri_array) : $genuri_array;

    // Updatăm rândul utilizatorului logat
    $sql = "UPDATE profil_fan SET email = ?, nume = ?, nr_filme = ?, mesaj = ?, film_pref = ? WHERE username_owner = ?";
    $stmt = $pdo->prepare($sql);
    
    // Executăm interogarea cu datele prelucrate
    $stmt->execute([$email, $nume, $nr_filme, $mesaj, $genuri_text, $currentUser]);

    // Redirecționăm înapoi la pagina principală
    header("Location: index.php");
    exit;

} catch (PDOException $e) {
    die("Eroare la salvarea feedback-ului: " . $e->getMessage());
}
?>