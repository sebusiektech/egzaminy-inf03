<?php
$polaczenie = mysqli_connect("localhost", "root", "", "matura");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$imie = isset($_GET['imie']) ? $_GET['imie'] : '';
$nazwisko = isset($_GET['nazwisko']) ? $_GET['nazwisko'] : '';
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Matura</title>
</head>

<body>
    <header>
        <h1>System informacji dla maturzystów</h1>
    </header>

    <aside>
        <img src="ma.jpg" alt="Matura">
        <img src="tu.jpg" alt="Matura">
        <img src="ra.jpg" alt="Matura">
    </aside>

    <section id="pierwszy">

        <?php
        echo "<h2>" . htmlspecialchars($imie) . " " . htmlspecialchars($nazwisko) . "</h2>";
        
        $zapytanie = "SELECT arkusz.rok, arkusz.sesja, arkusz.przedmiot, wynik.punkty FROM arkusz JOIN wynik ON arkusz.symbol = wynik.symbol WHERE wynik.maturzysta_id = $id";
        $wynik = mysqli_query($polaczenie, $zapytanie);

        while($wiersz = mysqli_fetch_assoc($wynik)){
            echo "<h3>" . $wiersz['rok'] . ' ' . $wiersz['sesja'] . "</h3>";
            echo "<p>" . $wiersz['przedmiot'] . ': ' . $wiersz['punkty'] . "</p>";
        }
        
        ?>

    </section>

    <section id="drugi">

        <div class="blok">
            <h4>Przedmioty</h4>
            <?php
            $zapytanie = "SELECT DISTINCT przedmiot FROM arkusz";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while ($wiersz = mysqli_fetch_assoc($wynik)) {
                echo " " . $wiersz['przedmiot'] . " ";
            }
            ?>
        </div>

        <div class="blok">
            <h4>Lata</h4>
            <?php
            $zapytanie = "SELECT MIN(rok), MAX(rok) FROM arkusz";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while ($wiersz = mysqli_fetch_assoc($wynik)) {
                echo $wiersz['MIN(rok)'] . " - " . $wiersz['MAX(rok)'];
            }
            ?>
        </div>

        <div class="blok">
            <h4>Najlepszy wynik</h4>
            <?php
            $zapytanie = "SELECT maturzysta_id, AVG(punkty) as Wynik FROM wynik GROUP BY maturzysta_id ORDER BY Wynik DESC LIMIT 1";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while ($wiersz = mysqli_fetch_assoc($wynik)) {
                echo $wiersz['Wynik'] . '%';
            }
            ?>
        </div>

        <div class="blok">
            <h4>Najgorszy wynik</h4>
            <?php
            $zapytanie = "SELECT maturzysta_id, AVG(punkty) as Wynik FROM wynik GROUP BY maturzysta_id ORDER BY Wynik ASC LIMIT 1";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while ($wiersz = mysqli_fetch_assoc($wynik)) {
                echo $wiersz['Wynik'] . "%";
            }
            ?>
        </div>

    </section>

    <footer>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>

</html>

<?php
$zamknij = mysqli_close($polaczenie);
?>