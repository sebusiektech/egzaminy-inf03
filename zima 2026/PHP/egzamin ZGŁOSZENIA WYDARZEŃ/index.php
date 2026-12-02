<?php
$polaczenie = mysqli_connect("localhost", "root", "", "zgloszenia");

if(isset($_POST['idPersonel']) && isset($_POST['dodaj'])){
    $idPersonel = $_POST['idPersonel'];
    $zapytanie = "INSERT INTO rejestr VALUES (NULL, CURDATE(), $idPersonel, 14)";
    $wynik = mysqli_query($polaczenie, $zapytanie);
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>ZGŁOSZENIA</title>
</head>
<body>
    <header>
        <h1>Zgłoszenia wydarzeń</h1>
    </header>

    <main>
        <section id="lewa">
            <h2>Personel</h2>

            <form action="index.php" method="post">
                <input type="radio" name="opcja" id="policjant" value="policjant" checked>
                <label for="policjant">Policjant</label>

                <input type="radio" name="opcja" id="ratownik" value="ratownik">
                <label for="ratownik">Ratownik</label>

                <button type="submit">Pokaż</button>
            </form>

            <?php
            if(isset($_POST['opcja'])){
                $id = $_POST['opcja'];    
                echo "<h3>Wybrano opcję: " . $id . "</h3>";
            }
            ?>

            <table>
                <tr>
                    <th>Id</th>
                    <th>Imię</th>
                    <th>Nazwisko</th>
                </tr>

                <?php
                if(isset($_POST['opcja'])){
                    $id = $_POST['opcja'];
                    $zapytanie = "SELECT id, imie, nazwisko FROM personel WHERE status = '$id';";
                    $wynik = mysqli_query($polaczenie, $zapytanie);

                    while($wiersz = mysqli_fetch_assoc($wynik)){
                        echo "<tr>";
                            echo "<td>" . $wiersz['id'] . "</td>";
                            echo "<td>" . $wiersz['imie'] . "</td>";
                            echo "<td>" . $wiersz['nazwisko'] . "</td>";
                        echo "</tr>";
                    }

                }
                
                ?>
            </table>
        </section>

        <section id="prawa">
            <h2>Nowe zgłoszenie</h2>
            <ol>
                <?php
                $zapytanie = "SELECT personel.id, personel.nazwisko FROM personel LEFT JOIN rejestr ON personel.id = rejestr.id_personel WHERE id_personel IS NULL;";
                $wynik = mysqli_query($polaczenie, $zapytanie);

                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<li>" . $wiersz['id'] . " " . $wiersz['nazwisko'];
                }
                ?>
            </ol>

            <form action="index.php" method="post">
                <label for="idPersonel">Wybierz id osoby z listy: </label>
                <input type="number" name="idPersonel" id="idPersonel" min="1" required>

                <button type="submit" name="dodaj">Dodaj zgłoszenie</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: sebusiektech</p>
    </footer>
</body>
</html>

<?php
$zamknij = mysqli_close($polaczenie);
?>