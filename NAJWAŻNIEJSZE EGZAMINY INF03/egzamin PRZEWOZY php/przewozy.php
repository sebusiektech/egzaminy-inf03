<?php
$polaczenie = mysqli_connect("localhost", "root", "", "przewozy");
mysqli_query($polaczenie, "set names 'UTF8'");

if(isset($_GET['usun'])){
    $id = (int) $_GET['usun'];

    $zapytanie3 = "DELETE FROM `zadania` WHERE id_zadania = $id;";
    mysqli_query($polaczenie, $zapytanie3);

    header('Location: przewozy.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Firma Przewozowa</title>
</head>
<body>
    <header>
        <h1>Firma przewozowa Półdarmo</h1>
    </header>

    <nav>
        <a href="kw1.jpg">kwerenda1</a>
        <a href="kw2.jpg">kwerenda2</a>
        <a href="kw3.jpg">kwerenda3</a>
        <a href="kw4.jpg">kwerenda4</a>
    </nav>

    <main>

        <section id="lewa">
            <h2>Zadania do wykonania</h2>
            <table>
                <tr>
                    <th>Zadanie do wykonania</th>
                    <th>Data realizacji</th>
                    <th>Akcja</th>
                </tr>

                <?php
                $zapytanie = "SELECT id_zadania, zadanie, data FROM zadania;";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                
                while($wiersz = mysqli_fetch_assoc($wynik)){
                    echo "<tr>";
                        echo "<td>" . $wiersz['zadanie'] . "</td>";
                        echo "<td>" . $wiersz['data'] . "</td>";
                        echo "<td><a href='?usun=" . $wiersz['id_zadania'] . "'>Usuń</a>";
                    echo "</tr>";
                }
                ?>

                <?php
                if(isset($_POST['dodaj'])){
                    $zadanie = $_POST['zadanie'];
                    $data = $_POST['data'];

                    $zapytanie2 = "INSERT INTO `zadania`(`zadanie`, `data`, `osoba_id`) VALUES ('$zadanie', '$data', 1);";
                    mysqli_query($polaczenie, $zapytanie2);

                    echo "<tr>";
                        echo "<td>" . $zadanie . "</td>";
                        echo "<td>" . $data . "</td>";
                    echo "</tr>";

                    header('Location: przewozy.php');
                    exit;
                }
                ?>
            </table>

            <form action="przewozy.php" method="post">
                <label for="zadanie">Zadanie do wykonania: </label>
                <input type="text" name="zadanie" id="zadanie">

                <label for="data">Data realizacji: </label>
                <input type="date" name="data" id="data">

                <button type="submit" name="dodaj">Dodaj</button>
            </form>
        </section>

        <section id="prawa">
            <img src="auto.png" alt="auto firmowe">
            <h2>Nasza specjalność</h2>

            <ul>
                <li>Przeprowadzki</li>
                <li>Przewóz mebli</li>
                <li>Przesyłki gabarytowe</li>
                <li>Wynajem pojazdów</li>
                <li>Zakupy towarów</li>
            </ul>
        </section>

    </main>

    <footer>
        <p>Stronę wykonał: Sebastian Klepacz 5f1</p>
    </footer>
</body>
</html>

<?php
mysqli_close($polaczenie);
?>