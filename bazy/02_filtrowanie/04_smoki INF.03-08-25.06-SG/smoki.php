<?php
$link = new mysqli('localhost','root','','5e_1_smoki');

$sql = "SELECT DISTINCT pochodzenie
        FROM smok
        ORDER BY pochodzenie ASC";
$result = $link -> query($sql);
$countries = $result -> fetch_all(1);

$country_f = $_POST['country-f']??'';

$dragons = [];
if($country_f){
    $sql = "SELECT nazwa, dlugosc, szerokosc
    FROM smok
    WHERE pochodzenie = '$country_f'";
    
    $result = $link -> query($sql);
    $dragons = $result -> fetch_all(1);
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smoki</title> <link rel="stylesheet" href="styl.css">
    <script src="skrypty.js" defer></script>
    
</head>
<body>
    <header>

        <h2>
            Poznaj smoki!
        </h2>

    </header>

    <div class="flex">
        <nav>
            <div class="ndiv1">Baza</div>

            <div class="ndiv2">Opisy</div>

            <div class="ndiv3">Galeria</div>
        </nav>

        <main>
            <section class="msec1">

                <h3>
                    Baza smoków
                </h3>

                <form action="" method="post">

                    <select name="country-f" id="country-f">
                        <!-- <option>pochodzenie</option> -->
                        <!-- − Lista rozwijana wypełniona przez skrypt 1 -->
                         <?php
                            foreach($countries as $country){
                                echo "<option>{$country['pochodzenie']}</option>";
                            }
                         ?>
                    </select>

                    <button>Szukaj</button>

                </form>

                <table>
                    <tr>
                        <th>Nazwa</th>
                        <th>Długość</th>
                        <th>Szerokość</th>
                    </tr>

                    <!-- Kolejne wiersze są wypełnione przez skrypt 2 -->
                    <!-- SELECT nazwa, dlugosc, szerokosc -->
                    <!-- <tr>
                        <td>[nazwa]</td>
                        <td>[dlugosc]</td>
                        <td>[szerokosc]</td>
                    </tr> -->
                    <?php
                        if($country_f){
                            foreach($dragons as $dragon){
                                echo"
                                    <tr>
                                        <td>{$dragon['nazwa']}</td>
                                        <td>{$dragon['dlugosc']}</td>
                                        <td>{$dragon['szerokosc']}</td>
                                    </tr>";
                            }
                        }
                    ?>
                </table>

            </section>

            <section class="msec2">

                <h3>
                    Opisy smoków
                </h3>

                <dl>

                    <dt>Smok czerwony</dt>
                    <dd>Pochodzi z Chin. Ma 1000 lat. Żywi się mniejszymi zwierzętami. Posiada łuski cenne na rynkach wschodnich do wyrabiania lekarstw. Jest dziki i groźny.</dd>

                    <dt>Smok zielony</dt>
                    <dd>Pochodzi z Bułgarii. Ma 10000 lat. Żywi się mniejszymi zwierzętami, ale tylko w kolorze zielonym. Jest kosmaty. Z sierści zgubionej przez niego, tka się najdroższe materiały.</dd>

                    <dt>Smok niebieski </dt>
                    <dd>Pochodzi z Francji. Ma 100 lat. Żywi się owocami morza. Jest natchnieniem dla najlepszych malarzy. Często im pozuje. Smok ten jest przyjacielem ludzi i czasami im pomaga. Jest jednak próżny i nie lubi się przepracowywać.</dd>

                </dl>

            </section>

            <section class="msec3">

                <h3>Galeria</h3>

                <img src="smok1.jpg" alt="Smok czerwony">

                <img src="smok2.jpg" alt="Smok wielki">

                <img src="smok3.jpg" alt="Skrzydlaty łaciaty">

            </section>
        </main>
    </div>

    <footer>

        <p>Stronę opracował: numer</p>

    </footer>
</body>
</html>

<?php
$link -> close();
?>