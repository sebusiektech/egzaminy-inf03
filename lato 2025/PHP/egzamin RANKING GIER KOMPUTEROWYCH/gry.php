<?php
$polaczenie = mysqli_connect("localhost", "root", "", "gry");

if(isset($_POST['nazwa'])){
    $nazwa = $_POST['nazwa'];
    $opis = $_POST['opis'];
    $cena = $_POST['cena'];
    $zdjecie = $_POST['zdjecie'];

    $zapytanie = "INSERT INTO `gry`(`nazwa`, `opis`, `punkty`, `cena`, `zdjecie`) VALUES ('$nazwa','$opis',0 ,'$cena','$zdjecie');";
    mysqli_query($polaczenie, $zapytanie);
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Gry komputerowe</title>
</head>
<body>
    <header>
        <h1>Ranking gier komputerowych</h1>
    </header>

    <section id="lewa">
        <h3>Top 5 gier w tym miesiącu</h3>
        
        <ul>
            <?php
            $zapytanie = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5;";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo "<li>" . $wiersz['nazwa'] . " <span id='pkt'>" . $wiersz['punkty'] . "</span>" . "</li>";
            }
            ?>
        </ul>

        <h3>Nasz sklep</h3>

        <a href="http://sklep.gry.pl">Tu kupisz gry</a>

        <h3>Stronę wykonał</h3>
        <p>sebusiektech</p>
    </section>

    <section id="srodkowa">
        <?php
        $zapytanie = "SELECT id, nazwa, zdjecie FROM gry;";
        $wynik = mysqli_query($polaczenie, $zapytanie);

        while($wiersz = mysqli_fetch_assoc($wynik)){
            echo "<div>";
                echo "<img src='" . $wiersz['zdjecie'] . "' alt='" . $wiersz['nazwa'] . "' title='" . $wiersz['id'] . "'>";
                echo "<p>" . $wiersz['nazwa'] . "</p>";
            echo "</div>";
        }
        ?>
    </section>

    <section id="prawa">
        <h3>Dodaj nową grę</h3>

        <form action="gry.php" method="post">
            <label for="nazwa">nazwa</label>
            <br>
            <input type="text" name="nazwa" id="nazwa">
            <br>
            <label for="opis">opis</label>
            <br>
            <input type="text" name="opis" id="opis">
            <br>
            <label for="cena">cena</label>
            <br>
            <input type="text" name="cena" id="cena">
            <br>
            <label for="zdjęcie">zdjęcie</label>
            <br>
            <input type="text" name="zdjecie" id="zdjecie">
            <br>
            <button type="submit" name="dodaj">DODAJ</button>
        </form>
    </section>

    <footer>
        <form action="gry.php" method="post">
            <input type="text" name="id" id="id">
            <button type="submit" name="pokaz_opis">Pokaż opis</button>

            <?php
            if(isset($_POST['id'])){
                $id = $_POST['id'];
                
                $zapytanie = "SELECT nazwa, LEFT(`opis`, 100), punkty, cena FROM gry WHERE id = $id;";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                $wiersz = mysqli_fetch_array($wynik);

                echo "<h2>" . $wiersz['nazwa'] . ", " . $wiersz['punkty'] . " punktów, " . $wiersz['cena'] . " zł" . "</h2>";
                echo "<p>" . $wiersz[1] . "</p>";
            }
            ?>
        </form>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>