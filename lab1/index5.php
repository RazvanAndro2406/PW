<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>IMBD</title>

    <link id="theme-style" rel="stylesheet" href="../lab2/stil_normal.css">
    <link rel="stylesheet" href="../lab2/stil_carousel.css">
    <link rel="stylesheet" href="../lab2/stil_sortare_tabel.css">
    <style>
        /*am mutat codul in stil_normal.css */
    </style>
    
</head>
<body>

    <button id="dark-mode-toggle">🌙 Dark Mode</button>
    <nav class="main-nav">
    <ul>
        <li><a href="index5.html">Acasă</a></li>
        <li><a href="../lab2/orizontal.html">Varianta Orizontală</a></li>
        <li><a href="../lab2/vertical.html">Varianta Verticală</a></li>
        <li><a href="../lab2/responsive.html">Varianta Responsive</a></li>
        <li><a href="../lab2/sprite.html">Sprite</a></li>
        <li><a href="../lab2/tabel_responsive.html">Tabel resonsive</a></li>
    </ul>
    </nav>

    <!--&#10094 asta e butonul '<' -->
    <!--&#10095 asta e butonul '>' -->
    <!--implementarea JavaScript
    <div class="carousel-container">
        <button class="carousel-btn btn-prev" onclick="manualNav(-1)">&#10094;</button>
        <div id="carouselSlide" class="carousel-slide">
            <div class="carousel-content">
                <a id="carouselLink" href="#">Titlu Film</a>
            </div>
        </div>
        <button class="carousel-btn btn-next" onclick="manualNav(1)">&#10095;</button>
    </div>

-->

    <!--implementarea JQuery-->
    <div class="carousel-container">
        <button class="carousel-btn btn-prev">&#10094;</button>
        <div id="carouselSlide" class="carousel-slide">
            <div class="carousel-content">
                <a id="carouselLink" href="#">Titlu Film</a>
            </div>
        </div>
        <button class="carousel-btn btn-next">&#10095;</button>
    </div>

    <h1>Filme</h1>
    
    <table class="tabel-filme">
        <thead>
            <tr class="header-gri">
                <th>Poster</th>
                <th>Titlu Film</th>
                <th>Regizor</th>
                <th>Staruri</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><img src="../images/Inception.jpg" alt="Inception" width="50"></td>
                <td><a href="html5/inception.html">Inception (2010)</a></td>
                <td><a href="html5/christopher_nolan.php">Christopher Nolan</a></td>
                <td>
                    <div class="stars-container">
                        <table style="border:0;">
                            <tr>
                                <td style="color: black; border:0;">Leonardo DiCaprio</td>
                                <td style="color: azure; border:0;">Tom Hardy</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td><img src="../images/Interstellar.jpg" alt="Interstellar" width="50"></td>
                <td><a href="html5/interstellar.html">Interstellar (2014)</a></td>
                <td><a href="html5/christopher_nolan.php">Christopher Nolan</a></td>
                <td>
                    <div class="stars-container stars-green">
                        Matthew McConaughey
                    </div>
                </td>
            </tr>
            <tr>
                <td><img src="../images/Gladiator.jpg" alt="Gladiator" width="50"></td>
                <td><a href="html5/gladiator.html">Gladiator</a></td>
                <td><a href="html5/ridley_scott.php">Ridley Scott</a></td>
                <td>
                    <div class="stars-container">
                        <table style="border:0;">
                            <tr>
                                <td style="color: black; border:0;">Russell Crowe</td>
                                <td style="color: azure; border:0;">Joaquin Phoenix</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <h1 style="color: red">Am</h1>
    <h2 style="color: orange;">incercat</h2>
    <h3 style="color: yellow;">sa</h3>
    <h4 style="color: green;">fac</h4>
    <h5 style="color: blue;">un</h5>
    <h6 style="color: indigo;">curcubeu</h6>
    <h6 style="color: violet;">"((((((((((((()))))))))))))"</h6>

    
    <div class="curcubeu"></div>
    
    <table class="catalog-container">
        <tr class="catalog-header">
            <th colspan="2">CATALOG FILME</th>
        </tr>

        <tr>
            <td class="gen-scifi"><strong>Gen: Sci-Fi</strong></td>
            <td>
                <table>
                    <tr class="row-gri">
                        <th>Titlu Film</th>
                        <th>Regizor</th>
                        <th>An Lansare</th>
                    </tr>
                    <tr>
                        <td>Interstellar</td>
                        <td>Christopher Nolan</td>
                        <td class="text-center">2014</td>
                    </tr>
                    <tr>
                        <td>Dune: Part Two</td>
                        <td>Denis Villeneuve</td>
                        <td class="text-center">2024</td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td class="gen-drama"><strong>Gen: Dramă</strong></td>
            <td>
                <table>
                    <tr class="row-gri">
                        <th>Titlu Film</th>
                        <th>Regizor</th>
                        <th>An Lansare</th>
                    </tr>
                    <tr>
                        <td>The Shawshank Redemption</td>
                        <td>Frank Darabont</td>
                        <td class="text-center">1994</td>
                    </tr>
                    <tr>
                        <td>Oppenheimer</td>
                        <td>Christopher Nolan</td>
                        <td class="text-center">2023</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <h2>Top Filme - Sortare Clasică</h2>
    <div id="container-tabel-clasic"></div>

    <h2>Top Filme - Sortare Verticală</h2>
    <div id="container-tabel-vertical"></div>

    

    <!--
    lab4 cu JavaScript
    <script src="../lab4_JavaScript/carousel.js"></script>
    <script src="../lab4_JavaScript/dark_mode.js"></script>
    <script src="../lab4_JavaScript/sortare_tabele.js"></script>
    -->

    <!--lab5 cu JQuery-->
    <!--asta e necesar ca sa functioneze JQuery
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../lab5_JQuery/carousel.js"></script>
    <script src="../lab5_JQuery/dark_mode.js"></script>
    <script src="../lab5_JQuery/sortare_tabele.js"></script>

</body>
</html>