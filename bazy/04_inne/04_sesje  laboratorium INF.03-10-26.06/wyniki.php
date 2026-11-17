<?php
    // skrypt 2
    session_start();
    if(!isset($_SESSION['username'])){
        header('location:login.php');
        exit;
    }

    $username = $_SESSION['username'];

    $link = new mysqli('localhost','root','','5e_1_laboratorium');

    $sql = "SELECT imie, nazwisko, pesel, zlecenie.data as data_zlecenia, wynik.data as data_wyniku, plik
            FROM pacjent
            INNER JOIN Zlecenie ON zlecenie.idpacjenta = pacjent.id
            LEFT JOIN wynik ON zlecenie.id = wynik.idzlecenia;";
    $result = $link -> query($sql);
    $patients = $result -> fetch_all(1);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Przeglądaj wyniki</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Portal laboratorium</h1>
        <p>
            <!-- skrypt 2 -->
             Witaj, <strong><?=$username?> </strong>
        </p>
        <p><a href="wyloguj.php">Wyloguj</a></p>
    </header>
    <main>
        <h2>Wyniki Pacjentów</h2>
        <div class="tabela">
            <table>
                <tr>
                    <th>Imię pacjenta</th>
                    <th>Nazwisko pacjenta</th>
                    <th>PESEL</th>
                    <th>Data zlecenia</th>
                    <th>Data wykonania</th>
                    <th>Wynik</th>
                </tr>
                <!-- skrypt 3 -->
                <!-- <tr>
                    <td>imie</td>
                    <td>nazwisko</td>
                    <td>pesel</td>
                    <td>data_zlecenia</td>
                    <td>data_wyniku</td>
                    <td></td>
                </tr> -->

                <!-- <a href='{$patient['plik']}' target='_blank' rel='noopener noreferrer'>Wynik</a> -->

                <?php

                    foreach($patients as $patient){

                        if(empty($patient['plik'])){
                            $link = '';
                        }
                        else{
                            $link = "<a href='{$patient['plik']}' target='_blank' rel='noopener noreferrer'>Wynik</a>";
                        }

                        echo "
                            <tr>
                                <td>{$patient['imie']}</td>
                                <td>{$patient['nazwisko']}</td>
                                <td>{$patient['pesel']}</td>
                                <td>{$patient['data_zlecenia']}</td>
                                <td>{$patient['data_wyniku']}</td>
                                <td>$link</td>
                            </tr>
                        ";
                    };
                ?>
            </table>
        </div>
    </main>

    <footer>
        <p>
            Wykonał: 123
        </p>
    </footer>
</body>
</html>
<?php
    $link -> close();
?>