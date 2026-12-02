<?php
$polaczenie = mysqli_connect("localhost", "root", "", "przepisy");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Blog kulinarny</title>
</head>
<body>
    <aside>
        <a href="przepisy.php?id=1">Sernik</a>
        <br>
        <a href="przepisy.php?id=2">Sałatka</a>
        <br>
        <a href="przepisy.php?id=3">Pankejki</a>
        <br>
        <a href="przepisy.php?id=4">Nugetsy</a>
        <br>
        <a href="przepisy.php?id=5">Łosoś</a>
        <br>
        <a href="przepisy.php?id=6">Kociołek</a>
        <br>
        <a href="przepisy.php?id=7">Jagnięcina</a>
        <br>
        <a href="przepisy.php?id=8">Hamburgery</a>
        <br>
        <a href="przepisy.php?id=9">Eklerki</a>
        <br>
        <a href="przepisy.php?id=10">Churros</a>
        <br>

        <p>Autor: <br>00000000000</p>
    </aside>

    <main>
        <h1>
            <?php
            if(isset($_GET['id'])){
                $id = $_GET['id'];

                $zapytanie = "SELECT potrawy.nazwa, rodzaje.rodzaj FROM potrawy JOIN rodzaje USING(idRodzaje) WHERE potrawy.idPotrawy = '$id';";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                $wiersz = mysqli_fetch_assoc($wynik);

                echo $wiersz['rodzaj'];
            }
            ?>
        </h1>

        <?php
        if(isset($_GET['id'])){
            $id = $_GET['id'];

            $zapytanie = "SELECT nazwa, trudnosc, kalorie FROM potrawy WHERE idPotrawy = '$id';";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            $wiersz = mysqli_fetch_assoc($wynik);

            $trudnosc = $wiersz['trudnosc'];

            if($trudnosc == 1){
                $trudnosc = "łatwe";
            }
            elseif($trudnosc == 2){
                $trudnosc = "średnie";
            }
            else{
                $trudnosc = "trudne";
            }

            echo "<h2>" . $wiersz['nazwa'] . "</h2>";
            echo "<p>Trudność: " . $trudnosc . ", Kalorie: " . $wiersz['kalorie'] . "</p>";
        }
        
        ?>
    
        <img src="separator.png" alt="przepis">
        <p>Alergeny: 
            <?php
            if(isset($_GET['id'])){
                $id = $_GET['id'];

                $zapytanie = "SELECT potrawy.nazwa, alergeny.alergen FROM potrawy JOIN lista_alergenow USING(idPotrawy) JOIN alergeny USING(idAlergeny) WHERE potrawy.idPotrawy = '$id';";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo $wiersz['alergen'] . " ";
                }
            }
            ?>
        </p>

        <h2>Składniki</h2>

        <ul>
            <li>Lorem 1 kg</li>
            <li>Ipsum 2 szt.</li>
            <li>Dolor 200 g</li>
            <li>Sit amet (szczypta)</li>
        </ul>

        <p>
            <?php
            if(isset($_GET['id'])){
                $id = $_GET['id'];

                $zapytanie = "SELECT przepis, plik FROM potrawy WHERE idPotrawy = '$id';";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                $wiersz = mysqli_fetch_assoc($wynik);
                $plik = $wiersz['plik'];

                echo $wiersz['przepis'];
            }
            ?>
        </p>
    </main>

    <section style="background-image: url('<?php echo $plik; ?>');">
        <h1>Blog Kulinarny</h1>
    </section>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>