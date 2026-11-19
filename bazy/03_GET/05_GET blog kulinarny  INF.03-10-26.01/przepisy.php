<?php
    $link = new mysqli('localhost', 'root', '', '5e_1_przepisy');

    $id_g = $_GET['id']?? 7;

    $sql ="SELECT nazwa, rodzaj
            FROM potrawy
                INNER JOIN rodzaje ON potrawy.idRodzaje = rodzaje.idRodzaje
                WHERE idpotrawy = $id_g;";
    $result = $link -> query($sql);
    $type = $result -> fetch_assoc();

    $sql ="SELECT nazwa, trudnosc, kalorie
            FROM potrawy
            WHERE idpotrawy = $id_g;";
    $result = $link -> query($sql);
    $difficulties = $result -> fetch_assoc();

    $callories = $difficulties['kalorie'];
    $difficulty = $difficulties['trudnosc'];

    // if($difficulty == 1){
    //     $difficulty = "łatwe";
    // }
    // else if($difficulty == 2){
    //     $difficulty = "średnie";
    // }
    // else if($difficulty == 3){
    //     $difficulty = "trudne";
    // };

    switch($difficulty){
        case 1: $difficulty = "łatwe"; break;
        case 2: $difficulty = "średnie"; break;
        case 3: $difficulty = "trudne"; break;
    }

    $sql ="SELECT
    nazwa,
    alergen
FROM potrawy
    INNER JOIN lista_alergenow USING (idpotrawy)
    INNER JOIN alergeny USING (idalergeny)
WHERE idpotrawy = $id_g";
    $result = $link -> query($sql);
    $allergens = $result -> fetch_all(1);

    $sql="SELECT
    przepis,
    plik
FROM potrawy
WHERE idpotrawy = $id_g";
$result=$link->query($sql);
$file=$result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog kulinarny</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <aside>
        <a href="przepisy.php?id=1">Sernik</a>
        <a href="przepisy.php?id=2">Sałatka</a>
        <a href="przepisy.php?id=3">Pankejki</a>
        <a href="przepisy.php?id=4">Nugetsy</a>
        <a href="przepisy.php?id=5">Łosoś</a>
        <a href="przepisy.php?id=6">Kociołek</a>
        <a href="przepisy.php?id=7">Jagnięcina</a>
        <a href="przepisy.php?id=8">SernHamburgeryik</a>
        <a href="przepisy.php?id=9">Eklerki</a>
        <a href="przepisy.php?id=10">Churros</a>

        <p>
            Autor: 123
        </p>
    </aside>

    <main>
        <h1>

            <?=$type['rodzaj']?>
            <!-- skrypt 1 -->
        </h1>

        <!-- skrypt 2 -->

        <h2> <?=$difficulties['nazwa']?> </h2>

        <p>
            Kalorie: <?= $callories ?>, 
            Trudność: <?= $difficulty ?>

        </p>

        <img src="separator.png" alt="przepis">

        <p>
            Alergeny: <?php
                foreach($allergens as $allergen)
                    echo"{$allergen['alergen']} ";
            ?>
            <!-- skrypt 3 -->
        </p>
        <h2>Składniki</h2>
        <ul>
            <!-- lista.txt -->
        </ul>

        <p>
            <!-- skrypt 4 -->
             <?php
             echo"{$file['przepis']}";
             ?>
        </p>
    </main>

    <section style="background-image: url('<?=$file['plik']?>')">

    <h1>Blog kulinarny</h1>
    </section>
</body>
</html>

<?php
    $link -> close()
?>