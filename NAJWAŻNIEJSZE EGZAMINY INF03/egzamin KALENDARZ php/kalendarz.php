<?php
$polaczenie = mysqli_connect("localhost", "root", "", "kalendarz");
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Kalendarz</title>
</head>

<body>
    <header>
        <h1>Dni, miesiące, lata...</h1>
    </header>

    <section id="blok-napisu">
        <p>
            <?php
            $dzis = date("m-d");
            $pelnaData = date("d-m-Y");

            $dni = ["poniedziałek", "wtorek", "środa", "czwartek", "piątek", "sobota", "niedziela"];
            $nazwaDnia = $dni[date("N") - 1];

            $zapytanie = "SELECT imiona FROM imieniny WHERE data = '$dzis';";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            $wiersz = mysqli_fetch_assoc($wynik);

            echo "Dzisiaj jest czwartek, " . $pelnaData . ", imieniny: " . $wiersz['imiona'];
            ?>
        </p>
    </section>

    <section id="blok-lewy">
        <table>
            <tr>
                <th>liczba dni</th>
                <th>miesiac</th>
            </tr>

            <tr>
                <td rowspan="7">31</td>
                <td>styczeń</td>
            </tr>
            <tr>
                <td>marzec</td>
            </tr>
            <tr>
                <td>maj</td>
            </tr>
            <tr>
                <td>lipiec</td>
            </tr>
            <tr>
                <td>sierpień</td>
            </tr>
            <tr>
                <td>październik</td>
            </tr>
            <tr>
                <td>grudzień</td>
            </tr>
            <tr>
                <td rowspan="4">30</td>
                <td>kwiecień</td>
            </tr>
            <tr>
                <td>czerwiec</td>
            </tr>
            <tr>
                <td>wrzesień</td>
            </tr>
            <tr>
                <td>listopad</td>
            </tr>
            <tr>
                <td>28 lub 29</td>
                <td>luty</td>
            </tr>
        </table>
    </section>

    <section id="blok-srodkowy">
        <h2>Sprawdź kto ma urodziny</h2>

        <form action="kalendarz.php" method="post">
            <input type="date" name="data" id="data" min="2024-01-01" max="2024-12-31" required>
            <button type="submit" name="wyslij">wyślij</button>
        </form>

        <?php
        if(isset($_POST['data'])){
            $data = $_POST['data'];
            $zamienDate = date("m-d", strtotime($data));

            $zapytanie = "SELECT imiona FROM imieniny WHERE data = '$zamienDate';";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            $wiersz = mysqli_fetch_assoc($wynik);

            echo "Dnia " . $data . " są imieniny: " . $wiersz['imiona'];
            
        }
        ?>
    </section>

    <section id="blok-prawy">
        <a href="https://pl.wikipedia.org/wiki/Kalendarz_Majów" target="_blank"><img src="kalendarz.gif"
                alt="Kalendarz Majów"></a>
        <h2>Rodzaje kalendarzy</h2>
        <ol>
            <li>Słoneczny</li>

            <ul>
                <li>kalendarz Majów</li>
                <li>juliański</li>
                <li>gregoriański</li>
            </ul>

            <li>Księżycowy</li>

            <ul>
                <li>starogrecki</li>
                <li>babiloński</li>
            </ul>
        </ol>
    </section>

    <footer>
        <p>Stronę opracował: sebusiektech</p>
    </footer>
</body>

</html>

<?php
mysqli_close($polaczenie);
?>