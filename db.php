<?php
// Datele de conectare default pentru XAMPP
$host = 'localhost';
$user = 'root'; 
$pass = '';     // În XAMPP parola pentru root este goală implicit
$db   = 'lab7_pw';

// Creăm conexiunea folosind MySQLi
$conn = new mysqli($host, $user, $pass, $db);

// Verificăm dacă există erori la conectare
if ($conn->connect_error) {
    die("Conexiune eșuată: " . $conn->connect_error);
}

// Setăm charset-ul pentru a nu avea probleme cu diacriticele
$conn->set_charset("utf8mb4");
?>