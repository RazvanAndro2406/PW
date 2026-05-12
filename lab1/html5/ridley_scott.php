<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Ridley Scott</title>
    <link rel="stylesheet" href="../../lab2/stil_focus.css">
</head>
<body>
    <div style="text-align: center;">
        <a href="https://en.wikipedia.org/wiki/Ridley_Scott" target="_blank"><strong>Ridley Scott Wikipedia</strong></a>
        <h1>Profil Regizor: <b>Ridley Scott</b></h1>
        <img src="../../images/Ridley_Scott.jpg"  alt="Portret Ridley Scott" width="250">
    </div>

    <p title="Maestru al vizualului"> 
        Sir Ridley Scott este un regizor și producător de film britanic, faimos pentru stilul său vizual extrem de detaliat și atmosferic. 
        <span>A definit genul science-fiction modern și a readus în prim-plan epopeea istorică.</span>
    </p>

    <br>

    <h2>Filmografie</h2>

    <ul class="lista-principala">
        <li class="expandable">
            <span class="indicator">▶</span> <strong>Capodopere Science-Fiction</strong>
            <ol type="I" class="sublista">
                <li>
                    <b>Alien</b> (1979) - 
                    <span>Un amestec perfect de horror și SF.</span>
                </li>
                <li>
                    <b>Blade Runner</b> (1982) - 
                    <span>Un film neo-noir vizual revoluționar.</span>
                </li>
                <li>
                    <b>The Martian</b> (2015) - 
                    <span>Povestea optimistă a unui astronaut pe Marte.</span>
                </li>
            </ol>
        </li>
        <li class="expandable">
            <span class="indicator">▶</span> <strong>Epopei Istorice și Acțiune</strong>
            <ul class="sublista">
                <li><b>Gladiator</b> (2000)</li>
                <li><b>Kingdom of Heaven</b> (2005)</li>
                <li><b>Black Hawk Down</b> (2001)</li>
            </ul>
        </li>
    </ul>

    <div>
        <fieldset>
            <legend>Abonează-te la noutăți despre Ridley Scott</legend>
            
            <form action="#" method="post">

                <p>
                    <label for="nume">Numele tău:</label><br>
                    <input type="text" id="nume" name="nume" value="Popescu" maxlength="20">
                </p>

                <p>
                    <label for="judet">Alege județul:</label><br>
                    <select id="judet" name="judet">
                        <option value="">-- Selectează Județ --</option>
                        <option value="Bihor">Bihor</option>
                        <option value="Cluj">Cluj</option>
                        <option value="Timis">Timis</option>
                        <option value="Iasi">Iasi</option>
                        <option value="Brasov">Brasov</option>
                    </select>
                </p>

                <p>
                    <label for="localitate">Alege localitatea:</label><br>
                    <select id="localitate" name="localitate" disabled>
                        <option value="">-- Mai întâi alege județul --</option>
                    </select>
                </p>

                <p>
                    <label for="nr_filme">Câte filme regizate de Scott ai văzut?:</label><br>
                    <input type="number" id="nr_filme" name="nr_filme" max="30" value="0" min="0" step="1">
                </p>

                <p>
                    <label for="birthday">Birthday:</label><br>
                    <input type="date" id="birthday" name="birthday">
                </p>

                <p>
                    Gender:<br>
                    <input type="radio" name="gender" value="Male">Male<br>
                    <input type="radio" name="gender" value="Female" checked>Female<br>
                    <input type="radio" name="gender" value="Other">Other<br>
                </p>
                
                <p>
                    <!--redundant,din moment ce am deja campul Birthday-->
                    <!--in fine,las de dragul artei-->
                    <label for="varsta">Ce varsta ai?</label><br> 
                    <input type="number" id="varsta" name="varsta" max="99" value="0" min="0" step="1">
                </p>

                <p>
                    <label for="film-preferat">Filmul preferat:</label><br>
                    <select id="film-preferat" name="film">
                        <option value="gladiator">Gladiator</option>
                        <option value="alien">Alien</option>
                        <option value="blade-runner">Blade Runner</option>
                        <option value="kingdom-of-heaven">Kingdom of Heaven</option>
                    </select>
                </p>

                <label for="genuri">Ce gen de film îți place? (ține Ctrl apăsat pentru mai multe):</label><br>
                <select id="genuri" name="genuri[]" multiple size="5">
                    <option value="sf">Sci-Fi</option>
                    <option value="history">Istoric</option>
                    <option value="horror">Horror</option>
                    <option value="action">Acțiune</option>
                    <option value="drama">Dramă</option>
                </select>

                <br>
                <p>În ce parte a zilei preferi să vezi filmele?</p>
                <input type="checkbox" id="moment1" name="moment1" value="Dimineata">
                <label for="moment1"> Dimineața</label><br>
                <input type="checkbox" id="moment2" name="moment2" value="Pranz">
                <label for="moment2"> La Prânz</label><br>
                <input type="checkbox" id="moment3" name="moment3" value="Seara">
                <label for="moment3"> Seara</label><br>
                
                <p>
                    <label for="mesaj">De ce îți place stilul lui?</label><br>
                    <textarea id="mesaj" name="mesaj" rows="4" cols="50" placeholder="Scrie aici..."></textarea>
                </p>

                <input type="submit" value="Trimite opinia" onclick="return valideazaRidley(event)">
            </form>
        </fieldset>
    </div>

    <br>
    <button disabled>Momentan nu face nimic</button>
    
    <div style="text-align: center;">
        <p><a href="../index5.php">Înapoi la Catalogul de Filme</a></p>
    </div>

    <!--still JavaScript
    <script src="../../lab4_JavaScript/validare.js"></script>
    <script src="../../lab4_JavaScript/date_locatii.js"></script>
    <script src="../../lab4_JavaScript/liste_extendable.js"></script>
    -->

    <!--stil JQuery-->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../../lab5_JQuery/date_locatii.js"></script>
    <script src="../../lab5_JQuery/validare.js"></script>
    <script src="../../lab5_JQuery/liste_extendable.js"></script>
</body>
</html>