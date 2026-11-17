<?php
    $link = new mysqli('localhost','root','','5e_1_pogoda');

    $sql = "SELECT nazwa, kraj, temperatura
FROM miejscowosc
    INNER JOIN pomiary ON miejscowosc.id = pomiary.id_miejscowosc
WHERE id_miesiac = 7";

    $result = $link -> query($sql);
    $countries = $result -> fetch_all(1);
    

    $id=$_GET['id']??null;
    if($id){
    $sql="SELECT ROUND(AVG(temperatura),2) as avg_temperatura
    FROM pomiary
    WHERE id_miesiac = $id";
    $result=$link->query($sql);
    $temp_avg=$result->fetch_assoc();
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pogoda</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

    <header>

        <section class="h-left">

            <img src="slonce.png" alt="Słonecznie">

        </section>

        <section class="h-right">

            <h1>Pogoda w Europie</h1>

        </section>

    </header>

    <main>

        <section class="m-left">

            <h2>Temperatury w lipcu</h2>

            <table>

                <tr>
                    <th>Miasto</th>
                    <th>Kraj</th>
                    <th>Temperatura</th>
                    <th>Pogoda</th>
                </tr>

                <!-- skrypt 1 -->
                <!-- <tr>
                    <td>{nazwa}</td>
                    <td>{kraj}</td>
                    <td>{temperatura}</td>
                    <td>$image</td>
                </tr> -->

                <!-- <img src='slonce.png' alt='słonecznie'> -->
                <!-- <img src='chmury.png' alt='pochmurnie'> -->
                <!-- <img src='deszcz.png' alt='deszczowo'> -->
                <?php

                foreach($countries as $country){
                    $temp = $country['temperatura'];
                    if($temp > 30){
                        $image = "<img src='slonce.png' alt='słonecznie'>";
                    }
                    else if($temp < 26){
                        $image = "<img src='deszcz.png' alt='deszczowo'>";
                    }
                    else {
                        $image = "<img src='chmury.png' alt='pochmurnie'>";
                    }
                    echo "<tr>
                    <td>{$country['nazwa']}</td>
                    <td>{$country['kraj']}</td>
                    <td>{$country['temperatura']}</td>
                    <td>$image</td>
                </tr>";
                }
                ?>
            </table>

        </section>

        <section class="m-right">

            <h2>Średnie temperatury w roku</h2>

            <a href="index.php?id=1">Styczeń</a>
            <a href="index.php?id=2">Luty</a>
            <a href="index.php?id=3">Marzec</a>
            <a href="index.php?id=4">Kwiecień</a>
            <a href="index.php?id=5">Maj</a>
            <a href="index.php?id=6">Czerwiec</a>
            <a href="index.php?id=7">Lipiec</a>
            <a href="index.php?id=8">Sierpień</a>
            <a href="index.php?id=9">Wrzesień</a>
            <a href="index.php?id=10">Październik</a>
            <a href="index.php?id=11">Listopad</a>
            <a href="index.php?id=12">Grudzień</a>

            <p>Średnia temperatura dla wybranego miesiąca wynosi</p>

            <!-- skrypt 2 -->
             <?php
             if($id){
                echo"<h3>{$temp_avg['avg_temperatura']}stopni</h3>";
             }
             ?>

        </section>

    </main>

    <footer>

        <p>Numer zdającego: </p>

    </footer>
    
</body>
</html>
<?php
    $link -> close();
?>