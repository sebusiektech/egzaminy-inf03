<?php
$polaczenie = mysqli_connect("localhost", "root", "", "wodospady");

if(isset($_POST['id']) && isset($_POST['turysta'])){
    $id = $_POST['id'];
    $turysta = $_POST['turysta'];
    $zapytanie = "INSERT INTO `osiagniecia`(`idObiekt`, `idTurysta`) VALUES ($id, $turysta)";
    mysqli_query($polaczenie, $zapytanie);
}

?>
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styl.css">
    <title>Wodospady</title>
</head>

<body>
    <header>
        <h2>Łowcy wodospadów</h2>
    </header>

    <main>
        <aside>
            <?php
            $zapytanie = "SELECT idKontynent, nazwa FROM kontynenty";
            $wynik = mysqli_query($polaczenie, $zapytanie);

            while($wiersz = mysqli_fetch_assoc($wynik)){
                echo "<a href='index.php?id=" . $wiersz['idKontynent'] . "'>" . $wiersz['nazwa'] . "</a>";
            }
            ?>
        </aside>

        <section>
            <table>

                <tr>
                    <th>Identyfikator</th>
                    <th>Państwo</th>
                    <th>Nazwa wodospadu</th>
                    <th>Wysokość</th>
                </tr>
                
                <?php
                if(isset($_GET['id'])){
                $idKontynent = $_GET['id'];
                
                $zapytanie = "SELECT idObiekt, panstwo, nazwa, wartoscCechy FROM obiekty WHERE idRodzaj = 10 AND idKontynent = $idKontynent";
                
                }else{
                $zapytanie = "SELECT idObiekt, panstwo, nazwa, wartoscCechy FROM obiekty WHERE idRodzaj = 10 AND idKontynent = 6";
                }
                
                $wynik = mysqli_query($polaczenie, $zapytanie);
                
                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<tr>";
                        echo "<td>" . $wiersz['idObiekt'] . "</td>";
                        echo "<td>" . $wiersz['panstwo'] . "</td>";
                        echo "<td>" . $wiersz['nazwa'] . "</td>";
                        echo "<td>" . $wiersz['wartoscCechy'] . "</td>";
                    echo "</tr>";
                }  
                ?>
            </table>

            <h4>Wpisz osiągnięcie do bazy</h4>
            <form action="index.php" method="post">
                <label for="wodospad">identyfikator wodospadu</label>
                <input type="number" name="wodospad" id="wodospad">

                <label for="turysta">turysta</label>
                <select name="turysta" id="turysta">
                    <?php
                    $zapytanie = "SELECT idTurysta, nick FROM turysci";
                    $wynik = mysqli_query($polaczenie, $zapytanie);

                    while($wiersz = mysqli_fetch_assoc($wynik)){
                        echo "<option value='" . $wiersz['idTurysta'] . "'>" . $wiersz['nick'] . "</option>";
                    }
                    ?>
                </select>

                <button type="submit">Wpisz</button>
            </form>
        </section>
    </main>

    <article>
        <h3>Wodospady w Polsce</h3>
        <img src="kamienczyk.jpg" alt="wodospad">
        <img src="siklawica.jpg" alt="wodospad">
        <img src="siklawa.jpg" alt="wodospad">
        <img src="wilczki.jpg" alt="wodospad">
    </article>

    <footer>
        <p>Autor: sebusiektech</p>
    </footer>
</body>

</html>
<?php
$zamknij = mysqli_close($polaczenie);
?>