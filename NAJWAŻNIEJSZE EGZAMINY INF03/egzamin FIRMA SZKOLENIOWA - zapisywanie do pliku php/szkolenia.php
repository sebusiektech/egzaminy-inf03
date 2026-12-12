<?php
$polaczenie = mysqli_connect("localhost", "root", "", "firma");
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Firma szkoleniowa</title>
</head>

<body>
    <section id="kontener">

        <header>
            <img src="baner.jpg" alt="Szkolenia">
        </header>

        <nav>
            <ul>
                <li><a href="index.html">Strona główna</a></li>
                <li><a href="szkolenia.php">Szkolenia</a></li>
            </ul>
        </nav>

        <main>
            <?php
            $zapytanie = "SELECT Data, Temat FROM szkolenia ORDER BY Data ASC;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            $plik = fopen("harmonogram.txt", "w");

            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo "<p>" . $wiersz['Data'] . " " . $wiersz['Temat'] . "</p>";
                fwrite($plik, $wiersz['Data'] . " " . $wiersz['Temat'] . PHP_EOL);
            }

            fclose($plik);
            ?>
        </main>

        <footer>
            <h2>Firma szkoleniowa, ul. Główna 1, 23-456 Warszawa</h2>
            <p>Autor: sebusiektech</p>
        </footer>

    </section>
</body>

</html>

<?php
mysqli_close($polaczenie);
?>