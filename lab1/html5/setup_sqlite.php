<?php
try {
    // 1. Ne conectăm la baza de date (se va crea fișierul nou automat)
    $pdo = new PDO('sqlite:imdb_profile.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Creăm tabelul cu structura actualizată pentru Multi-User
    $sql = "CREATE TABLE IF NOT EXISTS profil_fan (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username_owner TEXT UNIQUE,
        nume TEXT,
        email TEXT,
        nr_filme INTEGER,
        mesaj TEXT,
        film_pref TEXT,              
        poza_cale TEXT               
    )";
    
    $pdo->exec($sql);

    // Afișăm un mesaj frumos de succes
    echo "<div style='font-family: Arial, sans-serif; background: #e6ffed; border: 1px solid #28a745; padding: 20px; border-radius: 5px; max-width: 600px; margin: 20px auto;'>";
    echo "<h2 style='color: #28a745; margin-top: 0;'>Succes!</h2>";
    echo "<p>Baza de date SQLite a fost (re)creată cu succes!</p>";
    echo "<p>Tabelul <strong>profil_fan</strong> conține acum coloana <code>username_owner</code>, deci datele utilizatorilor nu se vor mai încăleca.</p>";
    echo "<a href='christopher_nolan.php' style='display: inline-block; margin-top: 10px; padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 3px;'>Mergi la Profilul Nolan</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<h2 style='color: red; font-family: Arial;'>Eroare fatală: " . $e->getMessage() . "</h2>";
}
?>