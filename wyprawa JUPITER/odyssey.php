<?php
$polaczenie = mysqli_connect("localhost", "root", "", "jupiter");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Wyprawa Odyssey 11</title>
</head>
<body>

    <img src="jowisz.png" alt="Jowisz" title="Jowisz" id="jowisz">
    <img src="klucz.png" alt="Keys" id="klucz">

    <header>
        <h1>Wyprawa Odyssey 11</h1>
        <p>Załogowa misja na Jowisza (2011)</p>
    </header>

    <main>
        <section id="pamieci">
            <img src="algo.png" alt="O Algo">
            <h2>Ku pamięci O Algo</h2>
        </section>

        <section id="historii">
            <h2>Historia wyprawy</h2>
            <p>Statek Odyssey 11 wystartował w 2011 roku z pięcioosobową załogą. Celem misji było zbadanie księżyców Jowisza – Europy i Kallisto.</p>
            <p>29 sierpnia 2011 roku, w pobliżu Kallisto, załoga usłyszała rytmiczne stukanie w poszycie statku. Na pokład dostały się keys – istoty przypominające stare klucze, które potrafią naśladować głosy astronautów. Pilot do końca pozostał przy sterach i nadawał ostatnie wezwanie pomocy, a inżynier pokładowy bronił statku. Dowódca zdobył jedyną broń na pokładzie, powstrzymał atak i dotarł do kapsuły ratunkowej. Chwilę później łączność ze statkiem została zerwana.</p>
            <p>Dowódca jako jedyny przeżył i powrócił na Ziemię. Pozostali członkowie załogi zginęli, a ich ciała od 2011 roku pozostają w pobliżu Jowisza. Z misji zachowało się tylko nagranie z czarnej skrzynki. Agencja kosmiczna przygotowuje już misję Odyssey 12, której celem jest pokonanie keys. Hasło rekrutacji brzmi: <strong>Pomścimy O Algo!</strong></p>
        </section>

        <section id="zalogi">
            <h2>Załoga Odyssey 11</h2>
            <table>
                <tr>
                    <th>Członek załogi</th>
                    <th>Kryptonim</th>
                    <th>Funkcja</th>
                    <th>Powrót na Ziemię</th>
                </tr>

                <?php
                $zapytanie = "SELECT zaloga.imie, zaloga.nazwisko, zaloga.kryptonim, funkcje.nazwa, zaloga.powrot FROM funkcje JOIN zaloga ON funkcje.id = zaloga.id_funkcji JOIN misje ON zaloga.id_misji = misje.id WHERE misje.nazwa = 'Odyssey 11' ORDER BY nazwisko ASC;";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_array($wynik)){

                    $powrot = $wiersz[4];

                    echo "<tr>";
                        echo "<td>" . $wiersz[0] . "</td>";
                        echo "<td>" . $wiersz[2] . "</td>";
                        echo "<td>" . $wiersz[3] . "</td>";
                        if($powrot == 1){
                            echo "<td>TAK</td>";
                        }
                        else{
                            echo "<td class='pamiec'>NIE</td>";
                        }
                    echo "</tr>";
                }
                ?>
            </table>
        </section>

        <section id="rekrutacji">
            <h2>Pomścimy O Algo! Zgłoś się na misję Odyssey 12</h2>

            <form action="odyssey.php" method="post">
                <label for="imie">Imię:</label>
                <input type="text" name="imie" id="imie">
                <br>
                <label for="nazwisko">Nazwisko:</label>
                <input type="text" name="nazwisko" id="nazwisko">
                <br>
                <label for="wiek">Wiek:</label>
                <input type="number" name="wiek" id="wiek">
                <br>
                <label for="specjalizacja">Specjalizacja:</label>
                <select name="specjalizacja" id="specjalizacja">
                    <option value="pilot">pilot</option>
                    <option value="inzynier">inżynier</option>
                    <option value="lekarz">lekarz</option>
                    <option value="naukowiec">naukowiec</option>
                </select>
                <br>
                <button type="submit">Zgłaszam się</button>
            </form>

            <?php
            if(!empty($_POST['imie']) && !empty($_POST['nazwisko']) && !empty($_POST['wiek']) && !empty($_POST['specjalizacja'])){
                $imie = $_POST['imie'];
                $nazwisko = $_POST['nazwisko'];
                $wiek = $_POST['wiek'];
                $specjalizacja = $_POST['specjalizacja'];

                if($wiek < 21){
                    echo "<p>Zgłoszenie odrzucone. Kandydant musi mieć ukończone 21 lat.";
                }
                else{
                    $zapytanie = "INSERT INTO zgloszenie (`imie`, `nazwisko`, `wiek`, `specjalizacja`, `data_zgloszenia`) VALUES ('$imie', '$nazwisko', '$wiek', '$specjalizacja', CURDATE());";
                    mysqli_query($polaczenie, $zapytanie);

                    echo "<p>Zgłoszenie przyjęte! Witaj w załodze Odyssey 12, " . $imie . " " . $nazwisko . " (" . $specjalizacja . ").</p>";
                }
            }
            ?>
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