<?php
$polaczenie = mysqli_connect("localhost", "root", "", "remonty");
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Remonty</title>
</head>

<body>
    <header>
        <h1>Malowanie i gipsowanie</h1>
    </header>

    <main>
        <nav>
            <a href="kontakt.html">Kontakt</a>
            <a href="https://remonty.pl" target="_blank">Partnerzy</a>
        </nav>

        <aside>
            <img src="tapeta_lewa.png" alt="usługi">
            <img src="tapeta_prawa.png" alt="usługi">
            <img src="tapeta_lewa.png" alt="usługi">
        </aside>

        <section id="sekcja-lewa">
            <h2>Dla klientów</h2>

            <form action="zlecenia.php" method="post">
                <label for="pracownicy">Ilu co najmniej pracowników potrzebujesz?</label>
                <input type="number" name="pracownicy" id="pracownicy">

                <button type="submit">Szukaj firm</button>
            </form>

            <?php
            if(isset($_POST['pracownicy'])){
                $pracownicy = $_POST['pracownicy'];

                $zapytanie = "SELECT nazwa_firmy, liczba_pracownikow FROM wykonawcy WHERE liczba_pracownikow >= '$pracownicy';";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<p>" . $wiersz['nazwa_firmy'] . ", " . $wiersz['liczba_pracownikow'] . " pracowników</p>";
                }
            }
            ?>
        </section>

        <section id="sekcja-srodkowa">
            <h2>Dla wykonawców</h2>
            <form action="zlecenia.php" method="post">
                <select name="miasta" id="miasta">
                    <?php
                    $zapytanie = "SELECT DISTINCT miasto FROM klienci ORDER BY miasto ASC;";
                    $wynik = mysqli_query($polaczenie, $zapytanie);

                    while($wiersz = mysqli_fetch_assoc($wynik)){
                        echo "<option value='" . $wiersz['miasto'] . "'>" . $wiersz['miasto'] . "</option>";
                    }
                    ?>
                </select>
                <br>
                <input type="radio" name="rodzaj" id="malowanie" value="malowanie" checked>
                <label for="malowanie">malowanie</label>
                <br>
                <input type="radio" name="rodzaj" id="gipsowanie" value="gipsowanie">
                <label for="gipsowanie">gipsowanie</label>
                <br>
                <button type="submit" name="szukaj">Szukaj klientów</button>
            </form>

            <ul>
                <?php
                if(isset($_POST['szukaj'])){
                    $miasto = $_POST['miasta'];
                    $rodzaj = $_POST['rodzaj'];

                    $zapytanie = "SELECT imie, cena FROM zlecenia JOIN klienci USING (id_klienta) WHERE miasto = '$miasto' AND rodzaj = '$rodzaj';";
                    $wynik = mysqli_query($polaczenie, $zapytanie);

                    while($wiersz = mysqli_fetch_assoc($wynik)){
                        echo "<li>" . $wiersz['imie'] . " - " . $wiersz['cena'] . "</li>";
                    }
                }
                ?>
            </ul>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: <strong>sebusiektech</strong></p>
    </footer>

</body>

</html>

<?php
mysqli_close($polaczenie);
?>