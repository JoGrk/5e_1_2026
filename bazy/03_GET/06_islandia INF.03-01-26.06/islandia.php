<?php

    $link = new mysqli('localhost', 'root', '', '5e_1_islandia');

    $sql ="SELECT nazwa 
        FROM obiekty 
        WHERE panstwo = 'Islandia' AND idRodzaj = 10";
    $result = $link -> query($sql);
    $waterfalls = $result -> fetch_all(1);
    
    $sql = "SELECT nazwa 
        FROM obiekty 
        WHERE panstwo = 'Islandia' AND idRodzaj = 14";
    $result = $link -> query($sql);
    $names = $result -> fetch_all(1);

    $sql = "SELECT 
                idObiekt, 
                plik, 
                nazwa 
            FROM obiekty 
            WHERE panstwo = 'Islandia';";
    $result = $link -> query($sql);
    $photos = $result  -> fetch_all(1);

?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>Islandia</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>
   
    <header>
        <h1><a href="islandia.php">Zwiedzaj Islandię</a></h1>
    </header>
    <main>
        <h2>Galeria</h2>
        <section>
            <!-- SELECT 
                idObiekt, 
                plik, 
                nazwa  -->
                <?php
                foreach($photos as $photo){
                echo"<a href='obiekty.php?idObiekt={$photo['idObiekt']}'>
                    <img src='img/{$photo['plik']}' alt='{$photo['nazwa']}' title='{$photo['nazwa']}' class='miniatury'>
                </a>";
                }
                ?>
            <?php
            // Skrypt 3

            ?>
        </section>
    </main>

    <aside>
        <h3>Do zwiedzania</h3>
        <ul>
            <li>Wodospady:
                <ol>
                    <?php
                    // Skrypt 1
                     foreach($waterfalls as $waterfall){
                            echo"<li>{$waterfall['nazwa']}</li>";
                        }
                    
                    ?>
                </ol>
            </li>
            <li>Siedliska zwierząt:
                <ol>
                    <!-- <li>{$name['nazwa']}</li> -->
                    <?php
                    // Skrypt 2
                    foreach($names as $name){
                        echo "<li>{$name['nazwa']}</li>";
                    }
                  
                    ?>
                </ol>
            </li>
        </ul>
    </aside>
  
    <footer>
        <hr>
        <p>Autor: y</p>
    </footer>
   
</body>

</html>

<?php

    $link -> close();

?>