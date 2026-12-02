<?php
$polaczenie = mysqli_connect("localhost", "root", "", "bazar");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Zdrowy bazarek</title>
</head>
<body>
    <header>
        <h1>Zdrowy bazarek</h1>
    </header>

    <nav>
        <?php
        $zapytanie = "SELECT nazwa, plik FROM towar LIMIT 10";

        $wynik = mysqli_query($polaczenie, $zapytanie);

        while ($wiersz = mysqli_fetch_array($wynik)) {
            echo "<img src='" . $wiersz['plik'] . "' alt='" . $wiersz['nazwa'] . "' height='150px'>";
        }
        ?>
    </nav>

    <main>
        <aside>
            <img src="market.png" alt="bazarek">
        </aside>
        
        <section>
            <p>Wybierz owoc lub warzywo i podaj jego wagę.</p>
            <form action="index.php" method="post">
                <select id="id" name="id">
                    <?php
                    $zapytanie = "SELECT id, nazwa FROM towar";
                    $wynik = mysqli_query($polaczenie, $zapytanie);

                    while ($wiersz = mysqli_fetch_array($wynik)) {
                        echo "<option value='" . $wiersz['id'] . "'>" . $wiersz['nazwa'] . "</option>";
                    }
                    ?>
                </select>

                <input type="number" step="1" min="1" name="waga" id="waga">
                <button type="submit">Zamów</button>
            </form>

            <?php
            if(isset($_POST['waga'], $_POST['id'])){
                $id = (int)$_POST['id'];
                $waga = (int)$_POST['waga'];
                
                if($id > 0 && $waga > 0){
                    $zapytanie = "SELECT rodzaj, nazwa, cena FROM towar WHERE id = $id";
                    $wynik = mysqli_query($polaczenie, $zapytanie);
                    $wiersz = mysqli_fetch_array($wynik);
                    
                    if ($wiersz){
                        $nazwa = $wiersz['nazwa'];
                        $rodzaj = $wiersz['rodzaj'];
                        $cena = $wiersz['cena'] * $waga;
                        echo "<p>" . $rodzaj . " " . $nazwa . " wartość: " . $cena . " zł</p>";
                        
                        $zapytanie = "INSERT INTO zamowienie (id_towar, id_sklep, liczba_kg) VALUES ($id, 2, $waga)";
                        mysqli_query($polaczenie, $zapytanie);
                    }
                }
            }
            ?>
        </section>
    </main>    
    <footer>Stronę opracował: sebusiektech</footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>