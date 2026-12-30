<?php
$polaczenie = mysqli_connect("localhost", "root", "", "terminarz");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl6.css">
    <title>Zadania na lipiec</title>
</head>
<body>
    <header id="baner1">
        <img src="logo1.png" alt="lipiec">
    </header>

    <header id="baner2">
        <h1>TERMINARZ</h1>
        <p>najbliższe zadania: 
        <?php
        $zapytanie = "SELECT DISTINCT wpis FROM zadania WHERE dataZadania BETWEEN '2020-07-01' AND '2020-07-07' AND wpis != '';";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        
        while($wiersz = mysqli_fetch_array($wynik)){
            echo $wiersz['wpis'] . "; ";
        }
        ?>
        </p>
    </header>

    <main>
        <?php
        $zapytanie = "SELECT dataZadania, wpis FROM zadania WHERE miesiac = 'lipiec';";
        $wynik = mysqli_query($polaczenie, $zapytanie);

        while($wiersz = mysqli_fetch_array($wynik)){
            echo "<section class='kalendarz'>";
                echo "<h6>" . $wiersz[0] . "</h6>";
                echo "<p>" . $wiersz[1] . "</p>";
            echo "</section>";
        }
        ?>
    </main>

    <footer>
        <a href="sierpien.html">Terminarz na sierpień</a>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>