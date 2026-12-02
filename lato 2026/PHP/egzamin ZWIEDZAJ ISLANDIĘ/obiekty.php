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
        <h2>Opis miejsca</h2>

        <section>
            <?php
            if(isset($_GET['idObiekt'])){
                $id = $_GET['idObiekt'];

                $zapytanie = "SELECT plik, nazwa, nazwaCechy, wartoscCechy, opis, rodzaje.rodzaj FROM obiekty JOIN rodzaje ON obiekty.idRodzaj = rodzaje.idRodzaj WHERE idObiekt = $id;";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                
                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<img src='" . $wiersz['plik'] . "' alt='" . $wiersz['nazwa'] . "' class='miniatury'>";
                    echo "<h2>" . $wiersz['nazwa'] . "</h2>";
                    echo "<h3>" . $wiersz['rodzaj'] . "</h3>";
                    echo "<p>" . $wiersz['nazwaCechy'] . ": " . $wiersz['wartoscCechy'] . "</p>";
                    echo "<p>" . $wiersz['opis'] ."</p>";
                }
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