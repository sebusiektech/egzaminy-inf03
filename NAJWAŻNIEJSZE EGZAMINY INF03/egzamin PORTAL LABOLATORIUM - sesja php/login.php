<?php
$polaczenie = mysqli_connect("localhost", "root", "", "laboratorium");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Zaloguj się</title>
</head>
<body>

    <?php
    session_start();
    
    if(isset($_POST['login']) && $_POST['haslo'] && $_POST['login'] == 'admin' && $_POST['haslo'] == 'TajneHaslo321*'){
        $login = $_POST['login'];
        $haslo = $_POST['haslo'];
    
        $_SESSION['zalogowany'] = $login; 
        header("Location: wyniki.php");
        exit();
    }
    ?>

    <header>
        <h1>Portal laboratorium</h1>
    </header>

    <main id="formularz-logowania">
        <h2>Zaloguj się do systemu</h2>

        <form action="login.php" method="post">
            <label for="login">Login: </label>
            <input type="text" name="login" id="login">
            <br>
            <label for="haslo">Hasło: </label>
            <input type="password" name="haslo" id="haslo">
            <br>
            <button type="submit" id="przycisk">Zaloguj</button>
        </form>
    </main>

    <footer>
        <p>Wykonał: sebusiektech</p>
    </footer>
</body>
</html>

<?php
$zamknij = mysqli_close($polaczenie);
?>