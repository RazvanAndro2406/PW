<?php
// 1. Managementul sesiunii (Cerința 2)
session_start();

// Securitate: Dacă nu este logat, trimitem utilizatorul la login.php
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// 2. Prevenire Cache pentru butonul Back
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$rol = $_SESSION['rol'];
$username = $_SESSION['username'];
$currentUser = $_SESSION['username']; // Cheia noastră pentru multi-user

// 3. Cerința 7 și 8: Extragem date din SQLite cu PDO pentru precompletare
// Setăm valori default goale
$db_email = "";
$db_nume = "";
$db_nr_filme = "0";
$db_mesaj = "";
$db_gen = "";

try {
    // Ne conectăm la baza de date SQLite
    $pdo = new PDO('sqlite:lab1/html5/imdb_profile.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Căutăm profilul specific utilizatorului logat
    //am pus 'username_owner = ?' ca sa nu se faca SQL injection
    $stmt = $pdo->prepare("SELECT * FROM profil_fan WHERE username_owner = ?");
    $stmt->execute([$currentUser]);
    $profil = $stmt->fetch(PDO::FETCH_ASSOC);

    // Dacă e prima dată când intră pe site și nu are rând, îi creăm unul
    if (!$profil) {
        $insert = $pdo->prepare("INSERT INTO profil_fan (username_owner, nume, email, nr_filme) VALUES (?, ?, ?, 0)");
        // Îi punem un email generic pe baza username-ului
        $insert->execute([$currentUser, $currentUser, $currentUser . '@imdb.com']);
        
        // Re-citim datele proaspăt create
        $stmt->execute([$currentUser]);
        $profil = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Acum populăm variabilele pentru formular cu datele LUI
    // ?? Null Coalescing Operator
    $db_email = $profil['email'] ?? "";
    $db_nume = $profil['nume'] ?? "";
    $db_nr_filme = $profil['nr_filme'] ?? 0;
    $db_mesaj = $profil['mesaj'] ?? "";
    
    // În funcție de cum a rămas coloana în baza ta de date (gen_preferat sau film_pref)
    $db_gen = $profil['film_pref'] ?? ""; 
    
} catch (PDOException $e) {
    // Dacă baza nu există încă, lăsăm variabilele default să nu dea eroare
}
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>IMBD - Opinie Fan</title>
    <link rel="stylesheet" href="../PW/lab2/stil_normal.css">
    <link rel="stylesheet" href="../PW/lab2/stil_focus.css">
    <style>
        .logout-btn {
            background: none; border: none; color: white; 
            cursor: pointer; text-decoration: underline; font-family: inherit;
        }
        .logout-btn:hover { color: #ffc107; }
    </style>
</head>

<body>

    <nav class="main-nav">
        <ul style="display: flex; justify-content: space-between; list-style: none; align-items: center; padding: 10px 20px; background: #333;">
            <li><a href="../PW/lab1/index5.php" style="color: white; text-decoration: none;">Acasă</a></li>
            <li style="color: white;">
                Salut, <strong><?php echo htmlspecialchars($username); ?></strong>! 
                <form action="logout.php" method="POST" style="display: inline; margin-left: 15px;">
                    <button type="submit" class="logout-btn">Deconectare</button>
                </form>
            </li>
        </ul>
    </nav>

    <div style="padding: 20px;">

        <?php if ($rol === 'admin'): ?>
        <div style="background: #ffc107; padding: 15px; margin-bottom: 20px; border-radius: 5px; color: black;">
            <strong>MOD ADMINISTRATOR:</strong> 
            <a href="upload_poster.php" style="color: #004085;">Încarcă Poster Nou (Cerința 6)</a>
        </div>
        <?php endif; ?>

        <fieldset>
            <legend>Spune-ne cine ești pentru o mai bună experiență!</legend>
            
            <form id="feedbackForm" action="procesare_feedback.php" method="post">
                <p>
                    <label for="email">Emailul tău:</label><br>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($db_email); ?>">
                </p>
                
                <p>
                    <label for="nume">Numele tău:</label><br>
                    <input type="text" id="nume" name="nume" value="<?php echo htmlspecialchars($db_nume); ?>" maxlength="20">
                </p>

                <p>
                    <label for="nr_filme">Câte filme ai văzut până în momentul de față?:</label><br>
                    <input type="number" id="nr_filme" name="nr_filme" value="<?php echo htmlspecialchars($db_nr_filme); ?>">
                </p>

                <p>
                    Birthday: <input type="date" id="birthday" name="birthday"><br>
                    Gender:<br>
                    <input type="radio" name="gender" value="Male">Male<br>
                    <input type="radio" name="gender" value="Female" checked>Female<br>
                    <input type="radio" name="gender" value="Other">Other<br>
                </p>
                
                <p>
                    <label for="mesaj">Filmul preferat:</label><br>
                    <textarea id="mesaj" name="mesaj" rows="4" cols="50" placeholder="Scrie aici..."><?php echo htmlspecialchars($db_mesaj); ?></textarea>
                </p>

                <label for="genuri">Ce gen de film îți place? (ține Ctrl apăsat pentru mai multe):</label><br>
                <select id="genuri" name="genuri[]" multiple size="5">
                    <option value="sf" <?php if($db_gen == 'sf') echo 'selected'; ?>>Sci-Fi</option>
                    <option value="history" <?php if($db_gen == 'history') echo 'selected'; ?>>Istoric</option>
                    <option value="horror" <?php if($db_gen == 'horror') echo 'selected'; ?>>Horror</option>
                    <option value="action" <?php if($db_gen == 'action') echo 'selected'; ?>>Acțiune</option>
                    <option value="drama" <?php if($db_gen == 'drama') echo 'selected'; ?>>Dramă</option>
                </select>

                <br>
                <p>În ce parte a zilei preferi să vezi filmele?</p>
                <input type="checkbox" id="moment1" name="moment1" value="Dimineata">
                <label for="moment1"> Dimineața</label><br>
                <input type="checkbox" id="moment2" name="moment2" value="Pranz">
                <label for="moment2"> La Prânz</label><br>
                <input type="checkbox" id="moment3" name="moment3" value="Seara">
                <label for="moment3"> Seara</label><br>
        
                <input type="submit" id="submitBtn" value="Trimite opinia">
            </form>
        </fieldset>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="lab5_JQuery/validare.js"></script>
</body>
</html>