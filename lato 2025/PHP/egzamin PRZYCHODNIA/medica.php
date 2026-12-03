<?php
$polaczenie = mysqli_connect("localhost", "root", "", "medica");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="obraz2.png" type="image/x-icon">
    <link rel="stylesheet" href="styl.css">
    <title>Przychodnia Medica</title>
</head>
<body>
    <header>
        <h1>Abonamenty w przychodni Medica</h1>
    </header>

    <article>
        <?php
        $zapytanie = "SELECT nazwa, cena, opis FROM Abonamenty;";
        $wynik = mysqli_query($polaczenie, $zapytanie);

        while($wiersz = mysqli_fetch_assoc($wynik)){
            echo "<h3>Pakiet " . $wiersz['nazwa'] . " - cena " . $wiersz['cena'] . " zł</h3>";
            echo  "<p>" . $wiersz['opis'] . "</p>";
        }
        ?>
         <a href="opis.html">Dowiedz się więcej</a>
    </article>

    <main>

        <section id="pierwsza">
            <h2>Standardowy</h2>

            <ul>
                <?php
                $zapytanie = "SELECT nazwa, cecha FROM Cechy JOIN szczegolyabonamentu ON Cechy.id = szczegolyabonamentu.Cechy_id JOIN Abonamenty ON szczegolyabonamentu.Abonamenty_id = Abonamenty.id WHERE Abonamenty_id = 1;";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    $cecha = $wiersz['cecha'];

                    echo "<li>";
                        echo $cecha;
                    echo "</li>";
                }
                ?>
            </ul>
        </section>

        <section id="druga">
            <h2>Premium</h2>

            <ul>
                <?php
                $zapytanie = "SELECT nazwa, cecha FROM Cechy JOIN szczegolyabonamentu ON Cechy.id = szczegolyabonamentu.Cechy_id JOIN Abonamenty ON szczegolyabonamentu.Abonamenty_id = Abonamenty.id WHERE Abonamenty_id = 2;";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    $cecha = $wiersz['cecha'];

                    echo "<li>";
                        echo $cecha;
                    echo "</li>";
                }
                ?>
            </ul>
        </section>
        
        <section id="trzecia">
            <h2>Dziecko</h2>

            <ul>
                <?php
                $zapytanie = "SELECT nazwa, cecha FROM Cechy JOIN szczegolyabonamentu ON Cechy.id = szczegolyabonamentu.Cechy_id JOIN Abonamenty ON szczegolyabonamentu.Abonamenty_id = Abonamenty.id WHERE Abonamenty_id = 3;";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    $cecha = $wiersz['cecha'];

                    echo "<li>";
                        echo $cecha;
                    echo "</li>";
                }
                ?>
            </ul>
        </section>

    </main>

    <footer>
        <p><img src="obraz2.png" alt="przychodnia">Stronę przygotował: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>