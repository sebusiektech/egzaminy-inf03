<?php
$polaczenie = mysqli_connect("localhost", "root", "", "samochody");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Konfigurator samochodów</title>
</head>
<body>
    <header>
        <h1>Serwis konfiguracji samochodów</h1>
    </header>

    <nav>
        <h2>Samochody</h2>
        <h2>Konfigurator</h2>
        <h2>Kontakt</h2>
    </nav>

    <main>

        <section id="sekcja-lewa">
            <table>
                <?php
                $zapytanie = "SELECT marka, model, cena, nazwa, doplata FROM pojazdy JOIN kolory ON pojazdy.kolor = kolory.id WHERE model = 'alfa';";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                
                while($wiersz = mysqli_fetch_assoc($wynik)){

                    $pelna_kwota = $wiersz['cena'] + $wiersz['doplata'];
                    
                    echo "<tr>";
                        echo "<td>" . $wiersz['marka'] . "</td>";
                        echo "<td>" . $wiersz['model'] . "</td>";
                        echo "<td>" . $wiersz['nazwa'] . "</td>";
                        echo "<td>" . $pelna_kwota . "</td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </section>

        <section id="sekcja-srodkowa">
            <table>
                <tr>
                    <th colspan="2">Konfiguracja</th>
                    <th>Cena</th>
                </tr>

                <?php
                $zapytanie = "SELECT marka, model, cena FROM pojazdy ORDER BY RAND() LIMIT 2;";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                $nr = 1;

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<tr>";
                        echo "<td colspan='3'><img src='a" . $nr . ".jpg' alt='Konfiguracja 1'></td>"; 
                    echo "</tr>";

                    echo "<tr>";
                        echo "<td>Marka</td>"; 
                        echo "<td>" . $wiersz['marka'] . "</td>";
                        echo "<td rowspan='2'>" . $wiersz['cena'] . "</td>"; 
                    echo "</tr>";

                    echo "<tr>";
                        echo "<td>Model</td>"; 
                        echo "<td>" . $wiersz['model'] . "</td>"; 
                    echo "</tr>";

                    $nr++;
                }
                
                ?>

            </table>
        </section>

        <section id="sekcja-prawa">
            <h3>111 222 333</h3>

            <img src="a3.png" alt="Samochód">
        </section>

    </main>

    <footer>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>