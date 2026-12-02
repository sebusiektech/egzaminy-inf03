<?php
$polaczenie = mysqli_connect("localhost", "root", "", "kino");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Lista aktorów | KinoTEKA</title>
</head>
<body>
    <header id="header1">
        <h2><a href="aktor.php">KinoTEKA</a></h2>
    </header>

    <header id="header2">
        <p><em>W naszej bazie znajdują się najlepsi aktorzy</em></p>
    </header>

    <main>
        <h1>Najlepsi aktorzy tylko w naszym kinie</h1>

        <section id="aktorzy">
            <?php
            $zapytanie = "SELECT * FROM aktorzy ORDER BY nazwisko, imie ASC;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo "<a href='aktor.php?id=" . $wiersz['id_aktora'] . "'>";
                    echo "<div class='aktor'>";
                        echo "<img src='img/" . $wiersz['plik_awatara'] . "' alt='" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "' title='" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "'>";
                        echo "<p>" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "</p>";
                    echo "</div>";
                echo "</a>";
            }
            ?>
        </section>
    </main>

    <footer>
        <p>Autor: <strong>00000000000</strong></p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>