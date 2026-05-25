<?php
session_start();

//am adaugat asta ca sa creez un Token anti-CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['loggedin'])) { header("Location: ../../login.php"); exit; }

// 1. Luăm datele din sesiune pentru navigare (altfel dau eroare in HTML)
$username = $_SESSION['username']; 
$rol = $_SESSION['rol']; 
$currentUser = $_SESSION['username'];

try {
    $pdo = new PDO('sqlite:imdb_profile.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Căutăm profilul
    $stmt = $pdo->prepare("SELECT * FROM profil_fan WHERE username_owner = ?");
    $stmt->execute([$currentUser]);
    $profil = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$profil) {
        $insert = $pdo->prepare("INSERT INTO profil_fan (username_owner, nume, nr_filme) VALUES (?, ?, 0)");
        $insert->execute([$currentUser, $currentUser]); // Pune numele de user la ambele temporar
        
        // Re-citim datele
        $stmt->execute([$currentUser]);
        $profil = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    $db_nume = $profil['nume'] ?? "";
    $db_poza = $profil['poza_cale'] ?? "";
    $db_nr_filme = $profil['nr_filme'] ?? 0;
    $db_mesaj = $profil['mesaj'] ?? "";
    $db_film_pref = $profil['film_pref'] ?? "";

} catch (PDOException $e) {
    die("Eroare DB: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Christopher Nolan - Profil Regizor</title>
    <link rel="stylesheet" href="../../lab2/stil_normal.css">
    <link rel="stylesheet" href="../../lab2/stil_focus.css">
    <style>
        .nav-bar { background: #333; padding: 10px; display: flex; justify-content: space-between; color: white; }
        .logout-btn { background: none; border: none; color: gold; cursor: pointer; text-decoration: underline; }
        .profile-pic { border-radius: 50%; object-fit: cover; border: 2px solid #f5c518; margin-bottom: 10px; }
        .admin-box { background: #fff3cd; color: #856404; padding: 10px; border: 1px solid #ffeeba; margin-bottom: 10px; }
    </style>
</head>
<body>

    <nav class="nav-bar">
        <div>
            <a href="../../index.php" style="color: white; text-decoration: none;">Acasă</a>
        </div>
        <div>
            Logat ca: <b><?php echo htmlspecialchars($username); ?></b> (<?php echo $rol; ?>)
            <form action="../../logout.php" method="POST" style="display: inline; margin-left: 10px;">
                <button type="submit" class="logout-btn">Deconectare</button>
            </form>
        </div>
    </nav>

    <?php if ($rol === 'admin'): ?>
        <div class="admin-box">
            <strong>MOD ADMIN:</strong> Aveți permisiunea de a modifica baza de date și a vedea log-urile.
        </div>
    <?php endif; ?>

    <div style="padding: 20px;">
        <a href="https://en.wikipedia.org/wiki/Christopher_Nolan" target="_blank"><strong>Christopher Nolan Wikipedia</strong></a>
        <h1>Profil Regizor: <b>Christopher Nolan</b></h1>
        
        <img src="../../images/Christopher_Nolan.jpg" alt="Portret Christopher Nolan" width="250">

        <p>Christopher Nolan este un regizor britanic-american cunoscut pentru structurile narative complexe.</p>

        <hr>

        <fieldset>
            <legend>Zona ta de Fan (Precompletat & Upload)</legend>
            
            <div style="text-align: center; margin-bottom: 20px;">
                <h3>Poza ta de profil</h3>
                <?php if (!empty($db_poza) && file_exists($db_poza)): ?>
                    <img src="<?php echo $db_poza; ?>" width="120" height="120" class="profile-pic"><br>


                    <!--GRESIT-->
                    <!-- <a href="sterge_poza.php" style="color: red; font-size: 13px;">Șterge poza</a> -->

                    <!--CORECT-->
                    <a href="sterge_poza.php?token=<?php echo $_SESSION['csrf_token']; ?>" class="btn-stergere">
                        Șterge Poza de Profil
                    </a>


                <?php else: ?>
                    <div style="width: 120px; height: 120px; background: #ddd; margin: 0 auto; display: flex; align-items: center; justify-content: center; border-radius: 50%;">Fără poză</div>
                <?php endif; ?>
            </div>

            <form id="feedbackForm" action="procesare_profil.php" method="post" enctype="multipart/form-data">
                
                <p>
                    <label for="poza">Schimbă poza de profil (JPG/PNG):</label><br>
                    <input type="file" id="poza" name="poza">
                </p>

                <p>
                    <label for="nume">Numele tău:</label><br>
                    <input type="text" id="nume" name="nume" value="<?php echo htmlspecialchars($db_nume); ?>" maxlength="20">
                </p>

                <p>
                    <label for="nr_filme">Câte filme regizate de Nolan ai văzut?:</label><br>
                    <input type="number" id="nr_filme" name="nr_filme" max="20" min="0" step="1" value="<?php echo htmlspecialchars($db_nr_filme); ?>">
                </p>

                <p>
                    <label for="film-preferat">Filmul preferat:</label><br>
                    <select id="film-preferat" name="film">
                        <option value="inception" <?php if($db_film_pref == 'inception') echo 'selected'; ?>>Inception</option>
                        <option value="interstellar" <?php if($db_film_pref == 'interstellar') echo 'selected'; ?>>Interstellar</option>
                        <option value="memento" <?php if($db_film_pref == 'memento') echo 'selected'; ?>>Memento</option>
                        <option value="prestige" <?php if($db_film_pref == 'prestige') echo 'selected'; ?>>The Prestige</option>
                    </select>
                </p>

                <p>
                    <label for="mesaj">De ce îți place stilul lui?</label><br>
                    <textarea id="mesaj" name="mesaj" rows="4" cols="50"><?php echo htmlspecialchars($db_mesaj); ?></textarea>
                </p>

                <input type="submit" value="Salvează profilul și opinia">
            </form>
        </fieldset>
    </div>

    <p><a href="../../index.php">Înapoi la Catalogul de Filme</a></p>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../../lab5_JQuery/validare.js"></script>
</body>
</html>