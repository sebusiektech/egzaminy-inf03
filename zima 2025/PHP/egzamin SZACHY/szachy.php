<?php
$polaczenie = mysqli_connect("localhost", "root", "", "szachy");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>KOŁO SZACHOWE</title>
</head>
<body>
    <header>
        <h2>Koło szachowe <em>gambit piona</em></h2>
    </header>

    <section id="lewa">
        <h4>Polecane linki</h4>
        
        <ul>
            <li><a href="kw1.png">kwerenda1</a></li>
            <li><a href="kw2.png">kwerenda2</a></li>
            <li><a href="kw3.png">kwerenda3</a></li>
            <li><a href="kw4.png">kwerenda4</a></li>
        </ul>

        <img src="logo.png" alt="Logo koła">
    </section>

    <section id="prawa">
        <h3>Najlepsi gracze naszego koła</h3>

        <table>
            <tr>
                <th>Pozycja</th>
                <th>Pseudonim</th>
                <th>Tytuł</th>
                <th>Ranking</th>
                <th>Klasa</th>
            </tr>

            <?php
            $zapytanie = "SELECT pseudonim, tytul, ranking, klasa FROM zawodnicy WHERE ranking > 2787 ORDER BY ranking DESC;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            $numer = 1;
            
            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo "<tr>";
                    echo "<td>" . $numer . "</td>";
                    echo "<td>" . $wiersz['pseudonim'] . "</td>";
                    echo "<td>" . $wiersz['tytul'] . "</td>";
                    echo "<td>" . $wiersz['ranking'] . "</td>";
                    echo "<td>" . $wiersz['klasa'] . "</td>";
                echo "</tr>";

                $numer++;
            }
            ?>
        </table>

        <form action="szachy.php" method="post">
            <button type="submit" name="przycisk">Losuj nową parę graczy</button>
        </form>

        <?php
        if(isset($_POST['przycisk'])){
            $zapytanie = "SELECT pseudonim, klasa FROM zawodnicy ORDER BY RAND() LIMIT 2;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            echo "<h4>";
            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo $wiersz['pseudonim'] . " " . $wiersz['klasa'] . " ";
            }
            echo "</h4>";
        }
        ?>

        <p>Legenda: AM - Absolutny Mistrz, SM - Szkolny Mistrz, PM - Mistrz Poziomu, KM - Mistrz Klasowy</p>
    </section>

    <footer>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>