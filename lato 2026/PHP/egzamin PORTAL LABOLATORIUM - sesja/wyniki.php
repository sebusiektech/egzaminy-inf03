<?php
$polaczenie = mysqli_connect("localhost", "root", "", "laboratorium");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Przeglądaj wyniki</title>
</head>
<body>

    <?php
        session_start();

        if(!isset($_SESSION['zalogowany'])) {
            header("Location: login.php");
            exit();
        }
        else {
            $login = $_SESSION['zalogowany'];
        }
    ?>

    <header>
        <h1>Portal laboratorium</h1>
        <p>
            <?php
            echo "Witaj, <strong>" . $login . "</strong>";
            ?>
        </p>

        <p>
            <a href="wyloguj.php">Wyloguj</a>
        </p>
    </header>

    <main>
        <h2>Wyniki pacjentów</h2>
        
        <section>
            <table>
                <tr>
                    <th>Imię pacjenta</th>
                    <th>Nazwisko pacjenta</th>
                    <th>PESEL</th>
                    <th>Data zlecenia</th>
                    <th>Data wykonania</th>
                    <th>Wynik</th>
                </tr>

                <?php
                $zapytanie = "SELECT imie, nazwisko, pesel, Zlecenie.data, Wynik.data, plik FROM Pacjent JOIN Zlecenie ON Zlecenie.idPacjenta = Pacjent.id LEFT JOIN Wynik ON Zlecenie.id = Wynik.idZlecenia";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    $zlecenie = $wiersz['data'];
                    $wykonanie = $wiersz['data'];
                    $plik = $wiersz['plik'];

                    echo "<tr>";
                        echo "<td>" . $wiersz['imie'] . "</td>";
                        echo "<td>" . $wiersz['nazwisko'] . "</td>";
                        echo "<td>" . $wiersz['pesel'] . "</td>";
                        echo "<td>" . $zlecenie . "</td>";
                        echo "<td>" . $wykonanie . "</td>";
                        if(!empty($plik)){
                            echo "<td>" . "<a href='" . $plik . "' target='_blank'>wynik</a>" . "</td>";
                        }
                }
                ?>
            </table>
        </section>
    </main>

    <footer>
        <p>Wykonał: sebusiektech</p>
    </footer>
</body>
</html>

<?php
$zamknij = mysqli_close($polaczenie);
?>