<?php
$polaczenie = mysqli_connect("localhost", "root", "", "biblioteka");
mysqli_query($polaczenie, "set names 'UTF8'");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>BIBLIOTEKA  SZKOLNA</title>
</head>
<body>
    <header>
        <h2>STRONA BIBLIOTEKI SZKOLNEJ WIEDZAMIN</h2>
    </header>

    <section>
        <h3>Nasze dzisiejsze propozycje:</h3>

        <table>

            <tr>
                <th>Autor</th>
                <th>Tytuł</th>
                <th>Katalog</th>
            </tr>

            <?php
            $zapytanie = "SELECT autor, tytul, kod FROM ksiazki ORDER BY RAND() LIMIT 5;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo "<tr>";
                    echo "<td>" . $wiersz['autor'] . "</td>";
                    echo "<td>" . $wiersz['tytul'] . "</td>";
                    echo "<td>" . $wiersz['kod'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </section>

    <main>

        <article id="pierwszy">
            <img src="ksiazka1.jpg" alt="okładka książki">
            <p>Wed�ug r�nych poda� najpaskudniejsza ropucha nosi w g�owie pi�kny, cenny klejnot.</p>
        </article>
        
        <article id="drugi">
            <img src="ksiazka2.jpg" alt="okładka książki">
            <p>Panna Stefcia i Maryla nie s� to zbyt grzeczne damy, nawet nie s�uchaj� mamy...</p>
        </article>
        
        <article id="trzeci">
            <img src="ksiazka3.jpg" alt="okładka książki">
            <p>Ratuj mnie, przyjacielu, w ostatniej potrzebie: Kocham pi�kn� Iren�. Rodzice i ona...</p>
        </article>

    </main>

    <footer>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>