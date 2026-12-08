<?php

    $link = new mysqli('localhost', 'root', '', '5e_1_islandia');

    $sql ="SELECT nazwa 
        FROM obiekty 
        WHERE panstwo = 'Islandia' AND idRodzaj = 10";
    $result = $link -> query($sql);
    $waterfalls = $result -> fetch_all(1);

    $skrypt4 =[] 
    
    $idObiekt=$_GET['idObiekt']??'';
    if($idObiekt){
        $sql="SELECT plik, nazwa, nazwaCechy, wartoscCechy, opis, rodzaj FROM obiekty JOIN rodzaje USING(idRodzaj) WHERE idObiekt = $idObiekt;";
        $result=$link->query($sql);
        $skrypt4=$result->fetch_all(1);

        }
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
            <h2>Opis miejsca</h2>
            <section>
                <?php
                // Skrypt 4
                if($idObiekt){
                foreach($skrypt4 as $skrypt){
                echo"<img src='img/{$skrypt['plik']}' alt='{$skrypt['nazwa']}'><h2>{$skrypt['nazwa']}</h2>
                <h3>{$skrypt['rodzaj']}</h3>
                <p>{$skrypt['nazwaCechy']}: {$skrypt['wartoscCechy']}</p>
                <p>{$skrypt['opis']}</p>";
                }
        
        }?>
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
                        <?php
                        // Skrypt 2
                       
                        ?>
                    </ol>
                </li>
            </ul>
        </aside>
    
    <footer>
        <hr>
        <p>Autor: Chr1skyy</p>
    </footer>
    
</body>

</html>

<?php

    $link -> close();

?>