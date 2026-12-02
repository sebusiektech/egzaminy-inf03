<?php
$polaczenie = mysqli_connect("localhost", "root", "", "kino");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Informacje o aktorze | KinoTEKA</title>
</head>
<body>
    <header id="header1">
        <h2><a href="aktor.php">KinoTEKA</a></h2>
    </header>

    <header id="header2">
        <p><em>W naszej bazie znajdują się najlepsi aktorzy</em></p>
    </header>

    <main>
        <section class="profil-aktora">
            <?php
            if(isset($_GET['id'])){
                $id = $_GET['id'];

                $zapytanie = "SELECT imie, nazwisko, plik_awatara FROM aktorzy WHERE id_aktora = '$id';";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                $wiersz = mysqli_fetch_assoc($wynik);

                echo "<div>";
                    echo "<img src='img/" . $wiersz['plik_awatara'] . "' alt='" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "' title='" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "'>";
                    echo "<h1>" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "</h1>";
                echo "</div>";
            }
            ?>
        </section>

        <?php
        if(isset($_GET['id'])){
            $id = $_GET['id'];

            $zapytanie = "SELECT id_filmu, tytul, rok_produkcji FROM filmy JOIN filmy_aktorzy USING(id_filmu) WHERE id_aktora = '$id';";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            $liczba_rekordow = mysqli_num_rows($wynik);

            if($liczba_rekordow == 0){
                echo "<p>" . $wiersz['imie'] . " nie znajduje się na listach obsady znanych nam produkcji." . "</p>";
            } else{
                echo "<p>" . $wiersz['imie'] . " znajduje się na listach obsady " . $liczba_rekordow . " znanych nam produkcji." . "</p>";
            }
        }
        ?>
    </main>

    <footer>
        <p>Autor: <strong>00000000000</strong></p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>