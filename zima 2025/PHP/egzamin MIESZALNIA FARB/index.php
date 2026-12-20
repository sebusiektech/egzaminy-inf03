<?php
$polaczenie = mysqli_connect("localhost", "root", "", "mieszalnia");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="fav.png" type="image/x-icon">
    <link rel="stylesheet" href="styles.css">
    <title>Mieszalnia farb</title>
</head>
<body>
    <header>
        <img src="baner.png" alt="Mieszalnia farb">
    </header>

    <section id="formularz">
        <form action="index.php" method="post">
            <label for="dataOd">Data odbioru od: </label>
            <input type="date" name="dataOd" id="dataOd">
            
            <label for="dataDo">do: </label>
            <input type="date" name="dataDo" id="dataDo">

            <button type="submit">Wyszukaj</button>
        </form>
    </section>

    <main>
        <table>
            <tr>
                <th>Nr zamówienia</th>
                <th>Nazwisko</th>
                <th>Imię</th>
                <th>Kolor</th>
                <th>Pojemność [ml]</th>
                <th>Data odbioru</th>
            </tr>

            <?php
            if(isset($_POST['dataOd']) && isset($_POST['dataDo'])){
                $dataOd = $_POST['dataOd'];
                $dataDo = $_POST['dataDo'];

                $zapytanie = "SELECT Nazwisko, Imie, zamowienia.id, kod_koloru, pojemnosc, data_odbioru FROM klienci JOIN zamowienia ON klienci.Id = zamowienia.id_klienta WHERE data_odbioru BETWEEN '$dataOd' AND '$dataDo' ORDER BY data_odbioru ASC;";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_array($wynik)){
                    echo "<tr>";
                        echo "<td>" . $wiersz[2] . "</td>";
                        echo "<td>" . $wiersz[0] . "</td>";
                        echo "<td>" . $wiersz[1] . "</td>";
                        echo "<td style='background-color: #" . $wiersz[3] . "'>" . $wiersz[3] . "</td>";
                        echo "<td>" . $wiersz[4] . "</td>";
                        echo "<td>" . $wiersz[5] . "</td>";
                    echo "</tr>";
                }
            }
            else{
                $zapytanie2 = "SELECT Nazwisko, Imie, zamowienia.id, kod_koloru, pojemnosc, data_odbioru FROM klienci JOIN zamowienia ON klienci.Id = zamowienia.id_klienta ORDER BY data_odbioru ASC;";
                $wynik2 = mysqli_query($polaczenie, $zapytanie2);

                while($wiersz = mysqli_fetch_array($wynik2)){
                    echo "<tr>";
                        echo "<td>" . $wiersz[2] . "</td>";
                        echo "<td>" . $wiersz[0] . "</td>";
                        echo "<td>" . $wiersz[1] . "</td>";
                        echo "<td style='background-color: #" . $wiersz[3] . "'>" . $wiersz[3] . "</td>";
                        echo "<td>" . $wiersz[4] . "</td>";
                        echo "<td>" . $wiersz[5] . "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </table>
    </main>

    <footer>
        <h3>Egzamin INF. 03</h3>
        <p>Autor: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>