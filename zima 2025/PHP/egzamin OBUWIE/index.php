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
        <form action="zamow.php" method="post">

            <label for="model">Model: </label>
            <select name="model" id="model" class="kontrolki">
                <?php
                $zapytanie = "SELECT model FROM produkt;";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<option value='" . $wiersz['model'] . "'>" . $wiersz['model'] . "</option>";
                }
                ?>
            </select>

            <label for="rozmiar">Rozmiar: </label>
            <select name="rozmiar" id="rozmiar" class="kontrolki">
                <option value="40">40</option>
                <option value="41">41</option>
                <option value="42">42</option>
                <option value="43">43</option>
            </select>

            <label for="liczba">Liczba par: </label>
            <input type="number" name="liczba" id="liczba" class="kontrolki">

            <button type="submit" class="kontrolki">Zamów</button>
        </form>

        <?php
        $zapytanie = "SELECT model, nazwa, cena, nazwa_pliku FROM buty JOIN produkt USING(model);";
        $wynik = mysqli_query($polaczenie, $zapytanie);

        while($wiersz = mysqli_fetch_array($wynik)){
            echo "<section class='buty'>";
                echo "<img src='" . $wiersz[3] . "' alt='but męski'>";
                echo "<h2>" . $wiersz[1] . "</h2>";
                echo "<h5>Model: " . $wiersz[0] . "</h5>";
                echo "<h4>Cena: " . $wiersz[2] . "</h4>";
            echo "</section>";
        }
        ?>
    </main>

    <footer>
        <p>Autor strony: sebusiektech</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>