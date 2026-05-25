<!-- Gresit Path Traversal Attack
 
 <?php
session_start();

// Verificăm dacă utilizatorul este logat (păstrăm consistența aplicației)
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    die("Acces neautorizat. Te rugăm să te loghezi.");
}

// Preluăm parametrul din URL (ex: vizualizare.php?fisier=despre.txt)
$fisier = $_GET['fisier'] ?? '';

if (empty($fisier)) {
    die("Te rugăm să specifici un fișier prin parametrul 'fisier' în URL.");
}

// Presupunem că toate fișierele legitime se află într-un folder de documente (de exemplu 'uploads/')
$cale_completa = "uploads/" . $fisier;

// VULNERABILITATE: Verificăm existența și afișăm conținutul direct, fără filtrare de caractere precum '../'
if (file_exists($cale_completa)) {
    echo "<h3>Conținutul fișierului: " . htmlspecialchars($fisier) . "</h3>";
    echo "<pre>" . file_get_contents($cale_completa) . "</pre>";
} else {
    echo "Eroare: Fișierul specificat nu există în folderul dedicat.";
}
?> -->


<!--Corect-->
 <?php
session_start();

// 1. Verificăm dacă utilizatorul este logat
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    die("Acces neautorizat. Te rugăm să te loghezi.");
}

$fisier = $_GET['fisier'] ?? '';

if (empty($fisier)) {
    die("Te rugăm să specifici un fișier prin parametrul 'fisier' în URL.");
}

// 2. PATCH-ul pentru Path Traversal: Curățăm input-ul utilizatorului
// Funcția basename() va extrage doar "text.txt" din "../../../text.txt", eliminând riscul navigării în directoare
$fisier_sigur = basename($fisier);

// 3. Reconstruim calea doar în interiorul folderului dorit
$cale_completa = "uploads/" . $fisier_sigur;

// 4. Verificăm existența și afișăm conținutul în siguranță
if (file_exists($cale_completa)) {
    echo "<h3>Conținutul fișierului: " . htmlspecialchars($fisier_sigur, ENT_QUOTES, 'UTF-8') . "</h3>";
    echo "<pre>" . htmlspecialchars(file_get_contents($cale_completa), ENT_QUOTES, 'UTF-8') . "</pre>";
} else {
    echo "Eroare: Fișierul specificat nu există în folderul dedicat.";
}
?>