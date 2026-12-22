<?php
$polaczenie = mysqli_connect("localhost", "root" ,"", "obuwie1");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Obuwie</title>
</head>
<body>
    <header>
        <h1>Obuwie męskie</h1>
    </header>

    <main>
        <h2>Zamówienie</h2>

        <?php
        if(isset($_POST['model']) && isset($_POST['rozmiar']) && isset($_POST['liczba'])){
            $model = $_POST['model'];
            $rozmiar = $_POST['rozmiar'];
            $liczba = $_POST['liczba'];

            
            $zapytanie = "SELECT nazwa, cena, kolor, kod_produktu, material, nazwa_pliku FROM buty JOIN produkt USING(model) WHERE model = '$model';";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            $wiersz = mysqli_fetch_array($wynik);

            $wartoscCalkowita = $liczba * $wiersz['cena'];

            echo "<img src='" . $wiersz['nazwa_pliku'] . "' alt='but męski'>";
            echo "<h2>" . $wiersz['nazwa'] . "</h2>";
            echo "<p>cena za " . $liczba . " par: " . $wartoscCalkowita . " zł</p>";
            echo "<p>Szczegóły produktu: " . $wiersz['kolor'] . ", " . $wiersz['material'] . "</p>";
            echo "<p>Rozmiar: " . $rozmiar . "</p>";
        }
        ?>

        <a href="index.php">Strona główna</a>
    </main>

    <footer>
        <p>Autor strony: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>