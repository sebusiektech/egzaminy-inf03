<?php
$polaczenie = mysqli_connect("localhost", "root", "", "wedkowanie");
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl_1.css">
    <title>Wędkowanie</title>
</head>

<body>

    <header id="baner">
        <h1>Portal dla wędkarzy</h1>
    </header>

    <section id="blok-prawy">
        <img src="ryba1.jpg" alt="Sum">
        <br>
        <a href="kwerendy.txt">Pobierz kwerendy</a>
    </section>

    <section id="pierwszy-blok-lewy">
        <h3>Ryby zamieszkujące rzeki</h3>

        <ol>
            <?php
            $zapytanie = "SELECT nazwa, akwen, wojewodztwo FROM Ryby JOIN Lowisko ON Ryby.id = Lowisko.Ryby_id WHERE rodzaj = 3;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while ($wiersz = mysqli_fetch_assoc($wynik)) {
                echo "<li>" . $wiersz['nazwa'] . " pływa w rzece " . $wiersz['akwen'] . ", " . $wiersz['wojewodztwo'] . "</li>";
            }
            ?>
        </ol>
    </section>

    <section id="drugi-blok-lewy">
        <h3>Ryby drapieżne naszych wód</h3>
        <table>
            <tr>
                <th>L.p.</th>
                <th>Gatunek</th>
                <th>Występowanie</th>
            </tr>

            <?php
            $zapytanie = "SELECT id, nazwa, wystepowanie FROM Ryby WHERE styl_zycia = 1;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while ($wiersz = mysqli_fetch_assoc($wynik)) {
                echo "<tr>";
                echo "<td>" . $wiersz['id'] . "</td>";
                echo "<td>" . $wiersz['nazwa'] . "</td>";
                echo "<td>" . $wiersz['wystepowanie'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </section>

    <footer>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>

</html>

<?php
mysqli_close($polaczenie);
?>