<?php
$polaczenie = mysqli_connect("localhost", "root", "", "wykaz");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="fav.png" type="image/x-icon">
    <title>Wyszukiwarka miast</title>
</head>
<body>
    <section id="zawartosc">
        <header>
            <img src="baner.jpg" alt="Polska">
        </header>

        <section id="lewy-gorny">
            <h4>Podaj początek nazwy miasta</h4>

            <form action="index.php" method="post">
                <input type="text" name="poczatek" id="poczatek">
                <button type="submit">Szukaj</button>
            </form>

        </section>

        <section id="prawy">
            <h1>Wyniki wyszukiwania miast z uwzględnieniem filtra:</h1>

            <?php
            if(isset($_POST['poczatek'])){
                $poczatek = $_POST['poczatek'];

                $zapytanie = "SELECT miasta.nazwa, wojewodztwa.nazwa FROM wojewodztwa JOIN miasta ON wojewodztwa.id = miasta.id_wojewodztwa WHERE miasta.nazwa LIKE '$poczatek%' ORDER BY miasta.nazwa ASC;";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                echo "<p id='wynik'>" . $poczatek . "</p>";
                
                echo "<table>";
                    echo "<tr>";
                        echo "<th>Miasto</th>"; 
                        echo "<th>Województwo</th>"; 
                    echo "</tr>";

                    while($wiersz = mysqli_fetch_array($wynik)){
                        echo "<tr>";
                            echo "<td>" . $wiersz[0] . "</td>";
                            echo "<td>" . $wiersz[1] . "</td>";
                        echo "</tr>";
                    }
                echo "</table>";
            }
            ?>
        </section>

        <section id="lewy-dolny">
            <p>Egzamin INF. 03</p>
            <p>Autor: sebusiektech</p>
        </section>
    </section>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>