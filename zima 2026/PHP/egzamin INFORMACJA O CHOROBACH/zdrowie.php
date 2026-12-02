<?php
$polaczenie = mysqli_connect("localhost", "root", "", "choroby");
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Wykaz chorób</title>
</head>

<body>
    <header>
        <h1>Informacja o chorobach w Polsce</h1>
    </header>

    <nav>
        <a href="https://szpitale.pl/" target="_blank">Szpitale</a>
        <a href="https://www.przychodnie.pl/" target="_blank">Przychodnie</a>
        <a href="https://www.nfz.gov.pl/" target="_blank">NFZ</a>
    </nav>

    <main>
        <section id="lewa">
            <h2>Choroby zakaźne</h2>
            <ol>
                <?php
                $zapytanie = "SELECT nazwa FROM choroby WHERE zakazna = 'T' ORDER BY nazwa ASC";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while ($wiersz = mysqli_fetch_assoc($wynik)) {
                    echo "<li>" . $wiersz['nazwa'] . "</li>";
                }
                ?>
            </ol>
        </section>

        <section id="prawa">
            <h2>Objawy chorób</h2>
            <form action="zdrowie.php" method="post">
                <select name="choroba" id="choroba">
                    <option value=""></option>
                    <?php
                    $zapytanie = "SELECT id, nazwa FROM choroby";
                    $wynik = mysqli_query($polaczenie, $zapytanie);

                    while ($wiersz = mysqli_fetch_assoc($wynik)) {
                        echo "<option value='" . $wiersz['id'] . "'>" . $wiersz['nazwa'] . "</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="sprawdz" id="sprawdz">Sprawdź</button>
            </form>

            <section id="wynik">
                <?php

                if (isset($_POST['sprawdz'])) {
                    $choroba_id = $_POST['choroba'];
                    $zapytanie = "SELECT o.nazwa FROM objawy o JOIN choroby_objawy co ON o.id = co.id_objawy WHERE co.id_choroby = '$choroba_id';";
                    $wynik = mysqli_query($polaczenie, $zapytanie);
                    while ($wiersz = mysqli_fetch_assoc($wynik)) {
                        echo "<span>" . $wiersz['nazwa'] . "</span> ";
                    }
                }

                ?>
            </section>
        </section>
    </main>

    <footer>
        <p>Stronę opracował: sebusiektech</p>
    </footer>
    <img src="zdrowia.png" alt="Życzymy zdrowia!">
</body>

</html>

<?php
$zamknij = mysqli_close($polaczenie);
?>