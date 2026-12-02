<?php
$polaczenie = mysqli_connect("localhost", "root", "", "antyki");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Sprzedaż antyków</title>
</head>
<body>
    <header>
        <h1>Najlepsze antyki w mieście</h1>
    </header>

    <main>
        <section>
            <h2>- Sofy -</h2>
            <?php
            $zapytanie = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = 1";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<div class='mebel'>";
                        echo "<div class='obraz'>";
                            echo "<img src='sofy/" . $wiersz['plik'] . "'" . " alt='mebel'>";
                        echo "</div>";

                        echo "<div class='informacja'>";
                            echo "<h3>" . $wiersz['nazwa'] . "</h3>";
                            echo "<h4>styl " . $wiersz['styl']  . "</h4>";
                            echo "<h3>CENA: " . $wiersz['cena'] . " zł";
                            echo "<form action='index.php' method='post'>";
                                echo "<button type='submit' name='idMeble' value='" . (int) $wiersz['idMeble'] . "'>KUP</button>";
                            echo "</form>";
                        echo "</div>";

                        echo "<div class='opis'>";
                            echo $wiersz['opis'];
                        echo "</div>";

                    echo "</div>";
                }
            ?>

            <h2>- Fotele -</h2>
            <?php
            $zapytanie = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = 2";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<div class='mebel'>";
                        echo "<div class='obraz'>";
                            echo "<img src='fotele/" . $wiersz['plik'] . "'" . " alt='mebel'>";
                        echo "</div>";

                        echo "<div class='informacja'>";
                            echo "<h3>" . $wiersz['nazwa'] . "</h3>";
                            echo "<h4>styl " . $wiersz['styl']  . "</h4>";
                            echo "<h3>CENA: " . $wiersz['cena'] . " zł";
                            echo "<form action='index.php' method='post'>";
                                echo "<button type='submit' name='idMeble' value='" . (int) $wiersz['idMeble'] . "'>KUP</button>";
                            echo "</form>";
                        echo "</div>";

                        echo "<div class='opis'>";
                            echo $wiersz['opis'];
                        echo "</div>";

                    echo "</div>";
                }
            ?>

            <h2>- Komody -</h2>
            <?php
            $zapytanie = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = 3";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<div class='mebel'>";
                        echo "<div class='obraz'>";
                            echo "<img src='komody/" . $wiersz['plik'] . "'" . " alt='mebel'>";
                        echo "</div>";

                        echo "<div class='informacja'>";
                            echo "<h3>" . $wiersz['nazwa'] . "</h3>";
                            echo "<h4>styl " . $wiersz['styl']  . "</h4>";
                            echo "<h3>CENA: " . $wiersz['cena'] . " zł";
                            echo "<form action='index.php' method='post'>";
                                echo "<button type='submit' name='idMeble' value='" . (int) $wiersz['idMeble'] . "'>KUP</button>";
                            echo "</form>";
                        echo "</div>";

                        echo "<div class='opis'>";
                            echo $wiersz['opis'];
                        echo "</div>";

                    echo "</div>";
                }
            ?>

            <?php
            if(isset($_POST['idMeble'])){
                $idMeble = $_POST['idMeble'];
                $zapytanie = "INSERT INTO `zakupy`(`idKlienci`, `idMeble`, `sztuk`) VALUES (1, " . $idMeble . ",  1)";
                $wynik = mysqli_query($polaczenie, $zapytanie);
            }
            ?>
        </section>

        <aside>
            <h2>Koszyk</h2>
            <p>Zalogowano: Anna Kowalska</p>
            <?php
            $zapytanie = "SELECT nazwa, cena FROM meble JOIN zakupy ON meble.idMeble = zakupy.idMeble WHERE zakupy.idKlienci = 1";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            $kosztCalkowity = 0;

            echo "<ol>";
            while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<li>" . $wiersz['nazwa'] . ", cena: " . $wiersz['cena'] . "</li>";
                    $kosztCalkowity += $wiersz['cena'];            
            }
            echo "</ol>";
            echo "<p>Koszt całkowity: " . $kosztCalkowity . "</p>";
            ?>
        </aside>
    </main>

    <footer>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>
</html>
<?php
$zamknij = mysqli_close($polaczenie);
?>