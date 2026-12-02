<?php
$polaczenie = mysqli_connect("localhost", "root", "", "islandia");
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Islandia</title>
</head>

<body>
    <header>
        <h1><a href="islandia.php">Zwiedzaj Islandię</a></h1>
    </header>

    <aside>
        <h3>Do zwiedzania</h3>

        <ul>
            <li>Wodospady:</li>
            <ol>
                <?php
                $zapytanie = "SELECT nazwa FROM obiekty WHERE panstwo = 'Islandia' AND idRodzaj = 10";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<li>" . $wiersz['nazwa'] . "</li>";
                }
                ?>
            </ol>
        </ul>

        <ul>
            <li>Siedliska zwierząt:</li>
            <ol>
                <?php
                $zapytanie = "SELECT nazwa FROM obiekty WHERE panstwo = 'Islandia' AND idRodzaj = 14";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<li>" . $wiersz['nazwa'] . "</li>";
                }
                ?>
            </ol>
        </ul>
    </aside>

    <main>
        <h2>Galeria</h2>

        <section>
            <?php
            $zapytanie = "SELECT idObiekt, plik, nazwa FROM obiekty WHERE panstwo = 'Islandia'";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){

                echo "<a href='obiekty.php?idObiekt=" . $wiersz['idObiekt'] . "'>";
                    echo "<img src='" . $wiersz['plik'] . "' alt='" . $wiersz['nazwa'] . "' title='" . $wiersz['nazwa'] . "' class='miniatury'>";
                echo "</a>";
            }
            
            ?>
        </section>

    </main>

    <footer>
        <hr>
        <p>Autor: sebusiektech</p>
    </footer>
</body>

</html>

<?php
$zamknij = mysqli_close($polaczenie);
?>