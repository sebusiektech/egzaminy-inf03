<?php
$polaczenie = mysqli_connect("localhost", "root", "", "galeria");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Galeria</title>
</head>
<body>
    <header>
        <h1>Zdjęcia</h1>
    </header>

    <section id="lewa">
        <h2>Tematy zdjęć</h2>

        <ol>
            <li>Zwierzęta</li>
            <li>Krajobrazy</li>
            <li>Miasta</li>
            <li>Przyroda</li>
            <li>Samochody</li>
        </ol>
    </section>

    <section id="srodkowa">
        <?php
        $zapytanie = "SELECT plik, tytul, polubienia, imie, nazwisko FROM zdjecia JOIN autorzy ON zdjecia.autorzy_id = autorzy.id ORDER BY nazwisko ASC;";
        $wynik = mysqli_query($polaczenie, $zapytanie);

        while($wiersz = mysqli_fetch_array($wynik)){
            $polubienia = $wiersz[2];

            echo "<section class='zdjecie'>";
                echo "<img src='" . $wiersz[0] . "' alt='zdjęcie'>";
                echo "<h3>" . $wiersz[1] . "</h3>";
                if($polubienia > 40){
                    echo "<p>Autor: " . $wiersz[3] . " " . $wiersz[4] . ". <br>Wiele osób polubiło ten obraz.</p>";
                }
                else{
                    echo "<p>Autor: " . $wiersz[3] . " " . $wiersz[4] . "</p>"; 
                }
                echo "<a href='galeria.php' download='" . $wiersz[0] . "'>Pobierz</a>";
            echo "</section>";
        }
        ?>
    </section>

    <section id="prawa">
        <h2>Najbardziej lubiane</h2>

        <?php
        $zapytanie = "SELECT tytul, plik FROM zdjecia WHERE polubienia >= 100;";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        $wiersz = mysqli_fetch_array($wynik);

        echo "<img src='" . $wiersz[1] . "' alt='" . $wiersz[0] . "'>";
        ?>

        <strong>Zobacz wszystkie nasze zdjęcia</strong>
    </section>

    <footer>
        <h5>Stronę wykonał: sebusiektech</h5>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>