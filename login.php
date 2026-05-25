<?php

// // Forțăm browserul să trimită cookie-ul în orice context cross-site (VULNERABILITATE CSRF)
// ini_set('session.cookie_samesite', 'None');
// ini_set('session.cookie_secure', '0'); // '0' pentru că testezi pe http://localhost local fără SSL


session_start();
require_once 'db.php'; // Conectarea la MySQL folosind mysqli

// 1. Dacă este DEJA logat în sesiune, îl trimitem direct pe site
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php");
    exit;
}

// 2. AUTO-LOGIN (Remember Me)
if (isset($_COOKIE['remember_user'])) {
    $cookie_username = $_COOKIE['remember_user'];
    
    $sql = "SELECT u.username, r.nume_rol 
            FROM utilizatori u 
            JOIN roluri r ON u.rol_id = r.id 
            WHERE u.username = ?";
            
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $cookie_username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['rol'] = $user['nume_rol'];
            header("Location: index.php");
            exit;
        }
        $stmt->close();
    }
}

$mesaj_eroare = "";

// 3. PROCESARE FORMULAR DE LOGIN
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- VERIFICARE ANTI-ROBOT (CAPTCHA) ---
    // Preluăm ce a scris omul și ce a salvat serverul anterior
    $captcha_introdus = intval($_POST['captcha'] ?? 0);
    $captcha_corect = intval($_SESSION['captcha_rezultat'] ?? -1);

    if ($captcha_introdus !== $captcha_corect) {
        $mesaj_eroare = "Verificare eșuată! Ai calculat greșit rezultatul.";
    } else {
        // Dacă e om și a calculat corect, mergem mai departe cu logarea
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $remember_me = isset($_POST['remember_me']) ? true : false;
        
        $sql = "SELECT u.username, u.parola, r.nume_rol 
                FROM utilizatori u 
                JOIN roluri r ON u.rol_id = r.id 
                WHERE u.username = ?";
                
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                
                if ($password === $user['parola']) { 
                    $_SESSION['loggedin'] = true;
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['rol'] = $user['nume_rol'];
                    
                    if ($remember_me) {
                        setcookie("remember_user", $user['username'], time() + (86400 * 30), "/"); 
                    }
                    header("Location: index.php"); 
                    exit;
                } else {
                    $mesaj_eroare = "Parolă incorectă!";
                }
            } else {
                $mesaj_eroare = "Nu există un utilizator cu acest nume!";
            }
            $stmt->close();
        }


        //SQL Injection
        // $username = trim($_POST['username']);
        // $password = trim($_POST['password']);// pune  ------' OR '1'='1-------
        // $remember_me = isset($_POST['remember_me']) ? true : false;
        
        // // --- 1. SCHIMBARE: Includem și verificarea parolei direct în interogarea SQL prin concatenare
        // $sql = "SELECT u.username, u.parola, r.nume_rol 
        //         FROM utilizatori u 
        //         JOIN roluri r ON u.rol_id = r.id 
        //         WHERE u.username = '$username' AND u.parola = '$password'";
                
        // $result = $conn->query($sql);
        
        // if ($result) {
        //     if ($result->num_rows >= 1) {
        //         $user = $result->fetch_assoc();
                
        //         // --- 2. SCHIMBARE: Eliminăm verificarea manuală din PHP! 
        //         // Din moment ce rândul a fost returnat, înseamnă că interogarea a fost validă.
        //         $_SESSION['loggedin'] = true;
        //         $_SESSION['username'] = $user['username'];
        //         $_SESSION['rol'] = $user['nume_rol'];
                
        //         if ($remember_me) {
        //             setcookie("remember_user", $user['username'], time() + (86400 * 30), "/"); 
        //         }
        //         header("Location: index.php");
        //         exit;
        //     } else {
        //         // Dacă baza de date nu întoarce nimic, înseamnă că user-ul sau parola sunt greșite
        //         $mesaj_eroare = "Nume utilizator sau parolă incorectă!";
        //     }
        // } else {
        //     //asa e corect
        //     //$mesaj_eroare = "Eroare SQL: " . $conn->error;

        //     //varianta pt demonstrare XSS
        //     $mesaj_eroare = "Utilizatorul " . $_POST['username'] . " nu exista!";
        // }
    }
}

// --- GENERARE CAPTCHA NOU PENTRU FORMULAR ---
// Generăm mereu 2 numere noi când se încarcă pagina
$numar1 = rand(1, 10);
$numar2 = rand(1, 10);
$_SESSION['captcha_rezultat'] = $numar1 + $numar2; // Salvăm răspunsul corect în sesiune
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Login - IMDB</title>
    <style>
        body { background-color: #121212; color: white; font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background-color: #1e1e1e; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.5); width: 320px; }
        .login-box h2 { color: #f5c518; text-align: center; margin-top: 0; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; color: #ccc; font-size: 14px; }
        .input-group input[type="text"], .input-group input[type="password"], .input-group input[type="number"] { width: 100%; padding: 10px; border: none; border-radius: 4px; box-sizing: border-box; background: #333; color: white; }
        .btn { width: 100%; background-color: #f5c518; color: black; padding: 10px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.3s; }
        .btn:hover { background-color: #e0b414; }
        .error { color: #ff4d4d; text-align: center; margin-bottom: 15px; font-weight: bold; background: #3a1c1c; padding: 10px; border-radius: 4px; }
        .captcha-box { background: #2a2a2a; padding: 10px; border-left: 4px solid #f5c518; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>IMDB Login</h2>
        
        <!--2. Cross-Site Scripting (XSS)-->
        <!--fara htmlspecialchars browser-ul va interpreta direct etichetele html-->
        <!--pune asta la nume utilizator  <script>alert('Atac XSS Reusit!');</script>   --> 
        <!-- <?php if (!empty($mesaj_eroare)): ?>
            <div class="error"><?php echo $mesaj_eroare; ?></div>
        <?php endif; ?> -->

        <!--Corect-->
        <?php if (!empty($mesaj_eroare)): ?>
            <div class="error"><?php echo htmlspecialchars($mesaj_eroare); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="input-group">
                <label for="username">Nume utilizator:</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="input-group">
                <label for="password">Parolă:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="captcha-box input-group">
                <label for="captcha">Verificare anti-robot: <br><strong>Cât fac <?php echo $numar1; ?> + <?php echo $numar2; ?> ?</strong></label>
                <input type="number" id="captcha" name="captcha" required placeholder="Introdu rezultatul">
            </div>
            
            <div class="input-group">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="remember_me" style="margin-right: 10px;">
                    Ține-mă minte (Remember me)
                </label>
            </div>
            
            <button type="submit" class="btn">Autentificare</button>
        </form>
    </div>

</body>
</html>