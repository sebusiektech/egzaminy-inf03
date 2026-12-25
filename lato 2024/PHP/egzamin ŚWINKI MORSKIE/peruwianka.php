<?php
$polaczenie = mysqli_connect("localhost", "root", "", "hodowla");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Hodowla świnek morskich</title>
</head>
<body>
    <header>
        <h1>Hodowla świnek morskich - zamów świnkowe maluszki</h1>
    </header>

    <section id="lewa-menu">
        <a href="peruwianka.php">Rasa Peruwianka</a>
        <a href="american.php">Rasa American</a>
        <a href="crested.php">Rasa Crested</a>
    </section>

    <section id="prawa">
        <h3>Poznaj wszystkie rasy świnek morskich</h3>
        <ol>
            <?php
            $zapytanie = "SELECT rasa FROM rasy;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo "<li>" . $wiersz['rasa'] . "</li>";
            }
            ?>
        </ol>
    </section>

    <section id="lewa-glowny">
        <img src="peruwianka.jpg" alt="Świnka morska rasy peruwianka">
        <?php
        $zapytanie = "SELECT DISTINCT data_ur, miot, rasa FROM swinki JOIN rasy ON swinki.rasy_id = rasy.id WHERE rasy_id = 1;";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        $wiersz = mysqli_fetch_array($wynik);

        echo "<h2>Rasa: " . $wiersz[2] . "</h2>";
        echo "<p>Data urodzenia: " . $wiersz[0] . "</p>";
        echo "<p>Oznaczenie miotu: " . $wiersz[1] . "</p>";
        
        ?>

        <hr>

        <h2>Świnki w tym miocie</h2>

        <?php
        $zapytanie = "SELECT imie, cena, opis FROM swinki WHERE rasy_id = 1;";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        
        while($wiersz = mysqli_fetch_array($wynik)){
            echo "<h3>" . $wiersz[0] . " - " . $wiersz[1] . " zł</h3>";
            echo "<p>" . $wiersz[2] . "</p>";
        }
        ?>
    </section>

    <footer>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>