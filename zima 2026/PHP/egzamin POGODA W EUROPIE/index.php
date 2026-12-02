<?php
$polaczenie = mysqli_connect("localhost", "root", "", "pogoda");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Pogoda</title>
</head>
<body>
    <header id="header1">
        <img src="slonce.png" alt="Słonecznie">
    </header>

    <header id="header2">
        <h1>Pogoda w Europie</h1>
    </header>

    <main>
        <section id="lewa">
            <h2>Temperatury w lipcu</h2>

            <table>
                <tr>
                    <th>Miasto</th>
                    <th>Kraj</th>
                    <th>Temperatura</th>
                    <th>Pogoda</th>
                </tr>

                    <?php
                    $zapytanie = "SELECT nazwa, kraj, pomiary.temperatura FROM miejscowosc JOIN pomiary ON miejscowosc.id = pomiary.id_miejscowosc WHERE pomiary.id_miesiac = 7";
                    $wynik = mysqli_query($polaczenie, $zapytanie);

                    while($wiersz = mysqli_fetch_assoc($wynik)){
                        $temperatura = $wiersz['temperatura'];

                        echo "<tr>";
                            echo "<td>" . $wiersz['nazwa'] . "</td>";
                            echo "<td>" . $wiersz['kraj'] . "</td>";
                            echo "<td>" . $wiersz['temperatura'] . "</td>";
                            
                            if($temperatura > 30){
                                echo "<td><img src='slonce.png'></td>";
                            }
                            elseif($temperatura < 26){
                                echo "<td><img src='deszcz.png'></td>";
                            }
                            else{
                                echo "<td><img src='chmury.png'></td>";
                            }
                        
                        echo "</tr>";
                    }
                    ?>
            
            </table>
        
        </section>

        <section id="prawa">
            <h2>Średnie temperatury w roku</h2>

            <a href="index.php?id_miesiac=1">Styczeń</a>
            <a href="index.php?id_miesiac=2">Luty</a>
            <a href="index.php?id_miesiac=3">Marzec</a>
            <a href="index.php?id_miesiac=4">Kwiecień</a>
            <a href="index.php?id_miesiac=5">Maj</a>
            <a href="index.php?id_miesiac=6">Czerwiec</a>
            <a href="index.php?id_miesiac=7">Lipiec</a>
            <a href="index.php?id_miesiac=8">Sierpień</a>
            <a href="index.php?id_miesiac=9">Wrzesień</a>
            <a href="index.php?id_miesiac=10">Październik</a>
            <a href="index.php?id_miesiac=11">Listopad</a>
            <a href="index.php?id_miesiac=12">Grudzień</a>

            <p>Średnia temperatura dla wybranego miesiąca wynosi</p>

            <?php
            if(isset($_GET['id_miesiac'])){
                $id_miesiac = $_GET['id_miesiac'];

                $zapytanie = "SELECT ROUND(AVG(temperatura), 2) as srednia FROM pomiary WHERE id_miesiac = $id_miesiac";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                $wiersz = mysqli_fetch_assoc($wynik);

                echo "<h3>" . $wiersz['srednia'] . " stopni" . "</h3>";

            }
            ?>
        </section>
    </main>

    <footer>
        <p>Numer zdającego: sebusiektech</p>
    </footer>
</body>
</html>

<?php
$zamknij = mysqli_close($polaczenie);
?>