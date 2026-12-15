<?php
$polaczenie = mysqli_connect("localhost", "root", "", "konkurs");
mysqli_query($polaczenie, "set names 'UTF8'");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>WOLONTARIAT SZKOLNY</title>
</head>
<body>
    <header>
        <h1>KONKURS - WOLONTARIAT SZKOLNY</h1>
    </header>

    <section id="lewa">
        <h3>Konkursowe nagrody</h3>
        <form method="get">
            <button type="submit" name="odswiez">Konkursowe nagrody</button>
        </form>

        <table>
            <tr>
                <th>Nr</th>
                <th>Nazwa</th>
                <th>Opis</th>
                <th>Wartość</th>
            </tr>

            <?php
            $zapytanie = "SELECT nazwa, opis, cena FROM nagrody ORDER BY RAND() LIMIT 5;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            $numer = 1;

            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo "<tr>";
                    echo "<td>" . $numer . "</td>";
                    echo "<td>" . $wiersz['nazwa'] . "</td>";
                    echo "<td>" . $wiersz['opis'] . "</td>";
                    echo "<td>" . $wiersz['cena'] . "</td>";
                echo "</tr>";

                $numer++;
            }
            ?>
        </table>
    </section>

    <section id="prawa">
        <img src="puchar.png" alt="Puchar dla wolontariusza">

        <h4>Polecane linki</h4>

        <ul>
            <li><a href="kw1.png">Kwerenda1</a></li>
            <li><a href="kw2.png">Kwerenda2</a></li>
            <li><a href="kw3.png">Kwerenda3</a></li>
            <li><a href="kw4.png">Kwerenda4</a></li>
        </ul>
    </section>

    <footer>
        <p>Numer zdającego: 00000000000000</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>